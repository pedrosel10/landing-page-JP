<?php
/* Central: os últimos 30 dias (painel que nasce atrás das dunas do rodapé).
   ATENÇÃO: o servidor roda PHP 7.4. */
if (!function_exists('crm_db')) { exit; }

/* Mesmo recorte e mesmas contas dos indicadores do funil (admin/index.php):
   os leads que CHEGARAM nos últimos 30 dias e o que aconteceu com eles.
   Assim os números das duas telas são sempre iguais e as taxas fazem sentido. */
if (!function_exists('crm_central_mes')) {
    function crm_central_mes(): array
    {
        $db = crm_db();
        $desde = date('Y-m-d H:i:s', time() - 30 * 86400);
        $st = $db->prepare("SELECT COUNT(*) leads,
            COALESCE(SUM(qualificacao IN ('mql','sql')), 0) qualificados,
            COALESCE(SUM(agendada_em IS NOT NULL), 0) reunioes,
            COALESCE(SUM(status = 'ganho'), 0) vendas,
            COALESCE(SUM(status = 'ganho' AND agendada_em IS NOT NULL), 0) vendas_com_reuniao,
            COALESCE(SUM(CASE WHEN status = 'ganho' THEN valor_mensal ELSE 0 END), 0) receita
            FROM leads WHERE criado_em >= ?");
        $st->execute([$desde]);
        $m = $st->fetch();
        foreach (['leads', 'qualificados', 'reunioes', 'vendas', 'vendas_com_reuniao'] as $c) {
            $m[$c] = (int) $m[$c];
        }

        $st = $db->prepare('SELECT COUNT(*) FROM leads WHERE criado_em >= ? AND criado_em < ?');
        $st->execute([date('Y-m-d H:i:s', time() - 60 * 86400), $desde]);
        $m['antes'] = (int) $st->fetchColumn();
        /* Só compara em percentual se o CRM já recebia leads quando o período anterior começou */
        $primeiro = (string) $db->query('SELECT MIN(criado_em) FROM leads')->fetchColumn();
        $m['antes_completo'] = $primeiro !== '' && $primeiro <= date('Y-m-d H:i:s', time() - 59 * 86400);

        /* Tempo mediano até o primeiro contato, em segundos */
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
        $m['contato'] = $tempos ? $tempos[(int) floor(count($tempos) / 2)] : null;

        /* De onde vieram: clique do Google, utm_source ou clique da Meta, nessa ordem */
        $st = $db->prepare("SELECT lower(trim(utm_source)) fonte, (gclid <> '' OR gbraid <> '' OR wbraid <> '') g, (fbc <> '') f, COUNT(*) n
            FROM leads WHERE criado_em >= ? GROUP BY 1, 2, 3");
        $st->execute([$desde]);
        $origens = [];
        $m['sem_origem'] = 0;
        foreach ($st->fetchAll() as $o) {
            $fonte = (string) $o['fonte'];
            if ((int) $o['g'] || strpos($fonte, 'google') !== false || $fonte === 'youtube') {
                $nome = 'Google';
            } elseif (in_array($fonte, ['fb', 'ig', 'an', 'msg', 'meta'], true) || preg_match('/facebook|instagram/', $fonte) || ($fonte === '' && (int) $o['f'])) {
                $nome = 'Facebook e Instagram';
            } elseif ($fonte !== '') {
                $nome = mb_strtoupper(mb_substr($fonte, 0, 1)) . mb_substr($fonte, 1, 27);
            } else {
                $m['sem_origem'] += (int) $o['n'];
                continue;
            }
            $origens[$nome] = ($origens[$nome] ?? 0) + (int) $o['n'];
        }
        arsort($origens);
        if (count($origens) > 4) {
            $resto = array_sum(array_slice($origens, 3));
            $origens = array_slice($origens, 0, 3, true);
            $origens['Outras origens'] = $resto;
        }
        $m['origens'] = $origens;
        return $m;
    }

    function crm_mes_num($n): string
    {
        return number_format((float) $n, 0, ',', '.');
    }

    /* "14% dos leads"; sem base, sem percentual */
    function crm_mes_taxa(int $parte, int $todo, string $de): string
    {
        return $todo > 0 ? round($parte / $todo * 100) . '% ' . $de : '';
    }

    function crm_mes_tempo(?int $seg): array
    {
        if ($seg === null) {
            return ['', ''];
        }
        if ($seg < 3600) {
            return [(string) max(1, (int) round($seg / 60)), 'min'];
        }
        $v = $seg < 86400 ? round($seg / 3600, 1) : round($seg / 86400, 1);
        return [str_replace('.', ',', (string) $v), $seg < 86400 ? 'h' : ($v < 2 ? 'dia' : 'dias')];
    }

    /* Com base pequena o percentual engana ("+300%" de 1 para 4): aí mostra só a contagem */
    function crm_mes_comparacao(int $agora, int $antes, bool $completo): array
    {
        if ($antes === 0) {
            return ['', $agora > 0 ? 'Nenhum nos 30 dias anteriores, então ainda não há comparação.' : ''];
        }
        if ($antes < 10 || !$completo) {
            return ['', ($antes === 1 ? 'Foi 1' : 'Foram ' . crm_mes_num($antes)) . ' nos 30 dias anteriores.'];
        }
        $dif = (int) round(($agora - $antes) / $antes * 100);
        if ($dif === 0) {
            return ['', 'Praticamente igual aos 30 dias anteriores (' . crm_mes_num($antes) . ').'];
        }
        return [($dif > 0 ? '+' : '−') . crm_mes_num(abs($dif)) . '%', 'sobre os ' . crm_mes_num($antes) . ' dos 30 dias anteriores'];
    }
}

$m = crm_central_mes();
$dias = $r['dias'];
$comp = crm_mes_comparacao($m['leads'], $m['antes'], $m['antes_completo']);
$tempo = crm_mes_tempo($m['contato']);
$maior = max($dias);
$diaMaior = (string) array_search($maior, $dias, true);
?>
  <section class="mes" aria-labelledby="t-mes">
    <div class="mes-tela">
      <header class="mes-topo">
        <h2 id="t-mes">Últimos 30 dias</h2>
        <p>Quem chegou nesse período e até onde foi.</p>
        <a href="../admin/index.php">Abrir o funil</a>
      </header>

      <div class="mes-grade">
        <div class="mes-leads">
          <h3>Leads</h3>
          <p class="mes-n<?= $m['leads'] > 9999 ? ' longo' : '' ?>"><?= crm_mes_num($m['leads']) ?></p>
          <?php if ($comp[1] !== ''): ?><p class="mes-nota"><?php if ($comp[0] !== ''): ?><b><?= h($comp[0]) ?></b> <?php endif; ?><?= h($comp[1]) ?></p><?php endif; ?>
        </div>

        <div class="mes-grafico">
          <h3><?= $maior > 0 ? 'Por dia. O melhor foi ' . h(date('d/m', strtotime($diaMaior))) . ', com ' . crm_mes_num($maior) . '.' : 'Nenhum lead no período. Cada ponto aceso aqui será um lead.' ?></h3>
          <?= crm_pontos($dias) ?>
          <p class="mes-eixo"><span><?= h(date('d/m', strtotime((string) array_key_first($dias)))) ?></span><span>hoje: <?= crm_mes_num(end($dias)) ?></span></p>
        </div>

        <div>
          <h3>Qualificados</h3>
          <p class="mes-n"><?= crm_mes_num($m['qualificados']) ?></p>
          <p class="mes-nota"><?= h(crm_mes_taxa($m['qualificados'], $m['leads'], 'dos leads')) ?></p>
        </div>
        <div>
          <h3>Reuniões agendadas</h3>
          <p class="mes-n"><?= crm_mes_num($m['reunioes']) ?></p>
          <p class="mes-nota"><?= h(crm_mes_taxa($m['reunioes'], $m['leads'], 'dos leads')) ?></p>
        </div>
        <div class="mes-vendas<?= $m['vendas'] ? ' acesa' : '' ?>">
          <h3>Vendas</h3>
          <p class="mes-n"><?= crm_mes_num($m['vendas']) ?></p>
          <p class="mes-nota"><?php if ($m['receita'] > 0): ?><b>R$ <?= crm_mes_num($m['receita']) ?> por mês</b> <?php endif; ?><?= h(crm_mes_taxa($m['vendas_com_reuniao'], $m['reunioes'], 'das reuniões')) ?></p>
        </div>
        <div>
          <h3>Até o primeiro contato</h3>
          <?php if ($tempo[0] !== ''): ?>
            <p class="mes-n"><?= h($tempo[0]) ?><small> <?= h($tempo[1]) ?></small></p>
            <p class="mes-nota">tempo mediano</p>
          <?php else: ?>
            <p class="mes-nota mes-vazio">Aparece quando o primeiro lead for atendido.</p>
          <?php endif; ?>
        </div>

        <div class="mes-origens">
          <h3>De onde vieram</h3>
          <?php if ($m['origens']): ?>
            <?php $partes = $m['origens'] + ($m['sem_origem'] ? ['Sem origem marcada' => $m['sem_origem']] : []); $x = 0; $i = 0; ?>
            <div>
              <svg class="mes-barra" viewBox="0 0 1000 10" preserveAspectRatio="none" aria-hidden="true">
                <?php foreach ($partes as $nome => $n): $larg = $n / $m['leads'] * 1000; $i++; ?>
                  <rect class="<?= $nome === 'Sem origem marcada' ? 'o0' : 'o' . $i ?>" x="<?= number_format($x, 2, '.', '') ?>" y="0" width="<?= number_format(max(2, $larg - 3), 2, '.', '') ?>" height="10"/>
                <?php $x += $larg; endforeach; ?>
              </svg>
              <ul>
                <?php $i = 0; foreach ($partes as $nome => $n): $i++; ?>
                  <li class="<?= $nome === 'Sem origem marcada' ? 'o0' : 'o' . $i ?>"><b><?= crm_mes_num($n) ?></b> <?= h($nome) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php elseif ($m['leads']): ?>
            <p class="mes-nota">Nenhum desses leads trouxe a origem marcada. Ela aparece aqui quando o link do anúncio leva utm_source.</p>
          <?php else: ?>
            <p class="mes-nota">Aparece com os primeiros leads do período.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

