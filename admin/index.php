<?php
/* Funil de vendas (kanban): uma coluna por etapa, cards arrastáveis */

require __DIR__ . '/../inc/crm.php';
$usuario = crm_exigir_login();
$db = crm_db();

$qual = crm_texto($_GET['qual'] ?? '', 20);
$qual = isset(CRM_QUALIFICACAO[$qual]) ? $qual : '';
$busca = crm_texto($_GET['q'] ?? '', 80);
/* foco: só o que espera contato ou só o que está atrasado (avisos do topo e da Central) */
$foco = crm_texto($_GET['foco'] ?? '', 20);
$foco = in_array($foco, ['contato', 'atrasadas'], true) ? $foco : '';

$where = "(status IN ('novo','atendimento','agendada','realizada','proposta') OR (status IN ('ganho','perdido') AND fechado_em >= ?))";
$args = [date('Y-m-d H:i:s', time() - 30 * 86400)];
if ($qual !== '') {
    $where .= ' AND qualificacao = ?';
    $args[] = $qual;
}
if ($foco === 'contato') {
    $where .= " AND status = 'novo'";
} elseif ($foco === 'atrasadas') {
    $where .= " AND status IN ('novo','atendimento','agendada','realizada','proposta') AND proxima_acao_em < ?";
    $args[] = date('Y-m-d H:i:s');
}
if ($busca !== '') {
    $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $busca) . '%';
    $where .= " AND (nome LIKE ? ESCAPE '\\' OR empresa LIKE ? ESCAPE '\\' OR whatsapp LIKE ? ESCAPE '\\')";
    array_push($args, $like, $like, $like);
}
$st = $db->prepare("SELECT * FROM leads WHERE $where");
$st->execute($args);

$colunas = [];
foreach (CRM_STATUS as $etapa => $nome) {
    $colunas[$etapa] = [];
}
foreach ($st->fetchAll() as $l) {
    if (isset($colunas[$l['status']])) {
        $colunas[$l['status']][] = $l;
    }
}
/* Ordem dentro da coluna: novos pelos mais recentes; o resto pela próxima ação */
foreach ($colunas as $etapa => &$cards) {
    usort($cards, function ($a, $b) use ($etapa) {
        if ($etapa === 'novo' || $etapa === 'ganho' || $etapa === 'perdido') {
            return strcmp((string) ($b['fechado_em'] ?: $b['criado_em']), (string) ($a['fechado_em'] ?: $a['criado_em']));
        }
        $pa = $a['proxima_acao_em'] ?: '9999';
        $pb = $b['proxima_acao_em'] ?: '9999';
        return $pa === $pb ? strcmp((string) $a['etapa_desde'], (string) $b['etapa_desde']) : strcmp($pa, $pb);
    });
}
unset($cards);

/* ---------- indicadores dos últimos 30 dias */
$desde = date('Y-m-d H:i:s', time() - 30 * 86400);
$st = $db->prepare("SELECT COUNT(*) total,
    SUM(qualificacao IN ('mql','sql')) mql,
    SUM(qualificacao = 'desqualificado') desq,
    SUM(qualificacao = 'sql') sqls,
    SUM(agendada_em IS NOT NULL) reunioes,
    SUM(status = 'ganho') vendas,
    SUM(CASE WHEN status = 'ganho' THEN valor_mensal ELSE 0 END) receita
    FROM leads WHERE criado_em >= ?");
$st->execute([$desde]);
$k = $st->fetch();
/* Os mesmos números, dia a dia (pelo dia em que o lead chegou), para os pontos */
$porDia = [];
foreach (['total', 'mql', 'sqls', 'reunioes', 'vendas'] as $serie) {
    for ($i = 29; $i >= 0; $i--) {
        $porDia[$serie][date('Y-m-d', strtotime("-$i days"))] = 0;
    }
}
$st = $db->prepare("SELECT substr(criado_em, 1, 10) dia, COUNT(*) total, SUM(qualificacao IN ('mql','sql')) mql,
    SUM(qualificacao = 'sql') sqls, SUM(agendada_em IS NOT NULL) reunioes, SUM(status = 'ganho') vendas
    FROM leads WHERE criado_em >= ? GROUP BY dia");
$st->execute([$desde]);
foreach ($st->fetchAll() as $d) {
    foreach (array_keys($porDia) as $serie) {
        if (isset($porDia[$serie][$d['dia']])) {
            $porDia[$serie][$d['dia']] = (int) $d[$serie];
        }
    }
}
$st = $db->prepare('SELECT criado_em, primeiro_contato_em FROM leads WHERE primeiro_contato_em IS NOT NULL AND criado_em >= ?');
$st->execute([$desde]);
$tempos = [];
foreach ($st->fetchAll() as $t) {
    $a = strtotime($t['criado_em']);
    $b = strtotime($t['primeiro_contato_em']);
    if ($a && $b && $b >= $a) {
        $tempos[] = $b - $a;
    }
}
sort($tempos);
$mediana = $tempos ? $tempos[(int) floor(count($tempos) / 2)] : null;
$semContato = count($colunas['novo']);
$agora = date('Y-m-d H:i:s');
$atrasadas = 0;
foreach (CRM_ETAPAS_ABERTAS as $e) {
    foreach ($colunas[$e] as $l) {
        if ($l['proxima_acao_em'] && $l['proxima_acao_em'] < $agora) {
            $atrasadas++;
        }
    }
}
function pct($parte, $todo): string
{
    return $todo > 0 ? round($parte / $todo * 100) . '%' : '–';
}
function tempo_legivel(?int $seg): string
{
    if ($seg === null) {
        return '–';
    }
    if ($seg < 3600) {
        return max(1, (int) round($seg / 60)) . ' min';
    }
    return $seg < 86400 ? round($seg / 3600, 1) . ' h' : round($seg / 86400, 1) . ' dias';
}

$idsNaoVistos = [];
foreach ($colunas as $cards) {
    foreach ($cards as $l) {
        if ($l['visto_em'] === null) {
            $idsNaoVistos[] = (int) $l['id'];
        }
    }
}
$idsNaoVistos = array_values(array_diff($idsNaoVistos, $_SESSION['nao_auto'] ?? []));

crm_topo('Funil', $usuario, 'pagina-funil');
?>
<main class="funil-pagina"<?php if ($idsNaoVistos): ?> data-auto-visto data-ids="<?= h(implode(',', $idsNaoVistos)) ?>" data-csrf="<?= h(crm_csrf()) ?>"<?php endif; ?>>
  <div class="wrap">
    <div class="cabeca">
      <div>
        <h1>Funil de vendas</h1>
        <p class="muted">Arraste os cards entre as etapas ou abra o lead para atualizar.</p>
      </div>
      <form class="funil-filtros" method="get" action="index.php">
        <input type="search" name="q" value="<?= h($busca) ?>" placeholder="Buscar lead" aria-label="Buscar lead">
        <select name="qual" aria-label="Qualificação">
          <option value="">Todas as qualificações</option>
          <?php foreach (CRM_QUALIFICACAO as $q => $nome): ?>
            <option value="<?= h($q) ?>"<?= $qual === $q ? ' selected' : '' ?>><?= h($nome) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-escuro" type="submit">Filtrar</button>
        <?php if ($qual !== '' || $busca !== '' || $foco !== ''): ?><a class="limpar" href="index.php">Limpar</a><?php endif; ?>
      </form>
    </div>

    <section class="kpis kpis-6" aria-label="Indicadores dos últimos 30 dias">
      <div class="kpi"><span>Leads · 30 dias</span><b><?= (int) $k['total'] ?></b><small><?= (int) $k['desq'] ?> desqualificado<?= (int) $k['desq'] === 1 ? '' : 's' ?></small><?= crm_pontos($porDia['total'], 'lead', 'leads', 4) ?></div>
      <div class="kpi"><span>MQL</span><b><?= (int) $k['mql'] ?></b><small><?= pct($k['mql'], $k['total']) ?> dos leads</small><?= crm_pontos($porDia['mql'], 'MQL', 'MQL', 4) ?></div>
      <div class="kpi"><span>SQL</span><b><?= (int) $k['sqls'] ?></b><small><?= pct($k['sqls'], $k['mql']) ?> dos MQL</small><?= crm_pontos($porDia['sqls'], 'SQL', 'SQL', 4) ?></div>
      <div class="kpi"><span>Reuniões</span><b><?= (int) $k['reunioes'] ?></b><small>agendadas</small><?= crm_pontos($porDia['reunioes'], 'reunião', 'reuniões', 4) ?></div>
      <div class="kpi kpi-destaque"><span>Vendas</span><b><?= (int) $k['vendas'] ?></b><small>R$ <?= number_format((float) $k['receita'], 0, ',', '.') ?>/mês</small><?= crm_pontos($porDia['vendas'], 'venda', 'vendas', 4) ?></div>
      <div class="kpi"><span>1º contato</span><b><?= h(tempo_legivel($mediana)) ?></b><small>tempo mediano</small></div>
    </section>

    <?php if ($semContato || $atrasadas): ?>
      <div class="alertas-funil">
        <?php if ($semContato): ?><a class="alerta-chip" href="index.php?foco=contato"<?= $foco === 'contato' ? ' aria-current="true"' : '' ?>><?= $semContato ?> lead<?= $semContato > 1 ? 's' : '' ?> aguardando o 1º contato</a><?php endif; ?>
        <?php if ($atrasadas): ?><a class="alerta-chip" href="index.php?foco=atrasadas"<?= $foco === 'atrasadas' ? ' aria-current="true"' : '' ?>><?= $atrasadas === 1 ? '1 próxima ação atrasada' : $atrasadas . ' próximas ações atrasadas' ?></a><?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="quadro" data-quadro data-csrf="<?= h(crm_csrf()) ?>">
    <?php foreach ($colunas as $etapa => $cards): ?>
      <?php $soma = 0; foreach ($cards as $c) { $soma += (float) $c['valor_mensal']; } ?>
      <section class="coluna coluna-<?= h($etapa) ?>" data-etapa="<?= h($etapa) ?>" aria-label="<?= h(CRM_STATUS[$etapa]) ?>">
        <header class="coluna-cab" title="<?= h(CRM_ETAPAS_INFO[$etapa]['dica']) ?>">
          <b><?= h(CRM_STATUS[$etapa]) ?></b>
          <span class="coluna-qtd" data-qtd><?= count($cards) ?></span>
          <?php if ($etapa === 'ganho'): ?><small><?= $soma > 0 ? 'R$ ' . number_format($soma, 0, ',', '.') . '/mês em 30 dias' : 'últimos 30 dias' ?></small>
          <?php elseif ($etapa === 'perdido'): ?><small>últimos 30 dias</small>
          <?php elseif ($etapa === 'proposta' && $soma > 0): ?><small>R$ <?= number_format($soma, 0, ',', '.') ?>/mês</small><?php endif; ?>
        </header>
        <div class="coluna-cards" data-soltar>
          <?php foreach ($cards as $l): ?>
            <?php
            $parado = crm_parado($l);
            $acaoAtrasada = $l['proxima_acao_em'] && $l['proxima_acao_em'] < $agora;
            ?>
            <a class="card<?= $l['visto_em'] === null ? ' card-novo' : '' ?>" href="lead.php?id=<?= (int) $l['id'] ?>" draggable="true" data-id="<?= (int) $l['id'] ?>">
              <span class="card-selos">
                <?php if ($l['visto_em'] === null): ?><span class="ponto" title="Ainda não visto"></span><?php endif; ?>
                <?= crm_selo_qualificacao($l['qualificacao']) . crm_selo_exemplo($l) ?>
              </span>
              <b class="card-nome"><?= h($l['nome']) ?></b>
              <small class="card-empresa"><?= h($l['empresa']) ?></small>
              <span class="card-info"><?= h(crm_resumo_perfil($l)) ?></span>
              <?php if ($etapa === 'novo'): ?>
                <span class="card-tempo">Chegou <?= h(crm_tempo_relativo($l['criado_em'])) ?></span>
              <?php elseif ($etapa === 'ganho'): ?>
                <span class="card-valor">R$ <?= number_format((float) $l['valor_mensal'], 2, ',', '.') ?>/mês</span>
              <?php elseif ($etapa === 'perdido'): ?>
                <span class="card-tempo"><?= h(CRM_MOTIVOS_PERDA[$l['motivo_perda']] ?? '') ?></span>
              <?php endif; ?>
              <?php if ($l['proxima_acao'] !== '' && in_array($etapa, CRM_ETAPAS_ABERTAS, true)): ?>
                <span class="card-acao<?= $acaoAtrasada ? ' atrasada' : '' ?>"><?= $l['proxima_acao_em'] ? h(crm_data($l['proxima_acao_em'])) . ' · ' : '' ?><?= h($l['proxima_acao']) ?></span>
              <?php elseif (in_array($etapa, ['atendimento', 'agendada', 'realizada', 'proposta'], true)): ?>
                <span class="card-acao sem">Sem próxima ação</span>
              <?php endif; ?>
              <?php if ($parado): ?><span class="card-parado">Parado há <?= $parado ?> dia<?= $parado > 1 ? 's' : '' ?></span><?php endif; ?>
            </a>
          <?php endforeach; ?>
          <?php if (!$cards): ?><p class="coluna-vazia">Nenhum lead</p><?php endif; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
</main>
<?php crm_rodape();
