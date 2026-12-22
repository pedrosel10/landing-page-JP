<?php
/* Central: propostas e onboarding por cliente, arquivos e ferramentas. Recebe $r, $atalhos e $geral.
   Os botões com data-copiar trocam o próprio texto por "Copiado ✓": dentro deles só pode haver texto. */
if (!function_exists('crm_db')) { exit; }

/* Formulário de atalho (novo ou edição) */
function central_form_atalho(string $grupo, ?array $a = null): void
{
    $arquivos = $grupo === 'arquivos';
    ?>
    <form method="post" class="form atalho-form">
      <?= crm_csrf_campo() ?>
      <input type="hidden" name="acao" value="atalho_salvar">
      <input type="hidden" name="id" value="<?= (int) ($a['id'] ?? 0) ?>">
      <input type="hidden" name="grupo" value="<?= h($grupo) ?>">
      <label class="campo-link">Link<input name="url" maxlength="1000" required inputmode="url" autocomplete="off" value="<?= h($a['url'] ?? '') ?>" placeholder="<?= $arquivos ? 'Cole aqui o link da pasta' : 'https://' ?>"></label>
      <label>Nome<input name="nome" maxlength="60" required autocomplete="off" value="<?= h($a['nome'] ?? '') ?>" placeholder="<?= $arquivos ? 'Ex.: Criativos Meta Ads' : 'Ex.: Google Analytics' ?>"></label>
      <label>Descrição (opcional)<input name="descricao" maxlength="90" autocomplete="off" value="<?= h($a['descricao'] ?? '') ?>"></label>
      <button type="submit" class="btn btn-primario"><?= $a ? 'Salvar' : 'Adicionar' ?></button>
    </form>
    <?php
}

function central_lista_atalhos(string $grupo, array $itens): void
{
    ?>
    <ul class="atalhos atalhos-<?= h($grupo) ?><?= count($itens) > 5 ? ' atalhos-muitos' : '' ?>">
      <?php foreach ($itens as $a): ?>
        <li>
          <a class="atalho" href="<?= h($a['url']) ?>" target="_blank" rel="noopener noreferrer">
            <span class="atalho-seta" aria-hidden="true"></span>
            <span class="atalho-texto">
              <b><?= h($a['nome']) ?></b>
              <small><?= h($a['descricao'] !== '' ? $a['descricao'] : (string) parse_url($a['url'], PHP_URL_HOST)) ?></small>
            </span>
          </a>
          <details class="atalho-editar" name="folha">
            <summary aria-label="Editar <?= h($a['nome']) ?>"><span class="ao-fechar">Editar</span><span class="ao-abrir">Fechar</span></summary>
            <div class="folha">
              <?php central_form_atalho($grupo, $a); ?>
              <form method="post" class="folha-remover" data-confirmar="Remover o atalho &quot;<?= h($a['nome']) ?>&quot;? O arquivo ou site original não é apagado.">
                <?= crm_csrf_campo() ?>
                <input type="hidden" name="acao" value="atalho_excluir"><input type="hidden" name="grupo" value="<?= h($grupo) ?>">
                <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                <button type="submit" class="linkbtn">Remover atalho</button>
              </form>
            </div>
          </details>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php
}

/* Uma página do cliente (proposta ou onboarding): situação, barra e botões */
function central_trilha(array $t): void
{
    ?>
    <div class="trilha<?= $t['espera'] ? ' trilha-espera' : '' ?>">
      <div class="trilha-info">
        <p class="trilha-linha"><b><?= h($t['situacao']) ?></b><?php if ($t['medida'] !== ''): ?><span><?= h($t['medida']) ?></span><?php endif; ?></p>
        <progress class="barra barra-<?= (int) $t['max'] ?>" max="<?= (int) $t['max'] ?>" value="<?= (int) $t['valor'] ?>" aria-label="<?= h($t['rotulo']) ?>"></progress>
        <?php if ($t['falta'] !== ''): ?><p class="trilha-falta"><?= h($t['falta']) ?></p><?php endif; ?>
      </div>
      <div class="trilha-acoes">
        <a class="abrir" href="<?= h($t['ver']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= h('Apresentar: ' . $t['nome']) ?>">Apresentar</a>
        <?php if ($t['copiar'] !== ''): ?><button type="button" class="copiar" data-copiar="<?= h($t['copiar']) ?>" aria-label="<?= h('Copiar link: ' . $t['nome']) ?>">Copiar link</button><?php endif; ?>
      </div>
    </div>
    <?php
}

/* "há 16 h" e "ontem" ficam como estão; data cheia vira "em 03/10/2026" */
function central_quando_abriu(string $data): string
{
    $t = crm_tempo_relativo($data);
    return ctype_digit($t[0] ?? '') ? 'em ' . $t : $t;
}

/* Quem pede atenção: proposta enviada que ninguém abriu, em negócio ainda aberto */
$semAbrir = (int) crm_db()->query("SELECT COUNT(*) FROM propostas p JOIN leads l ON l.id = p.lead_id
    WHERE p.ativa = 1 AND p.ultima_visita IS NULL AND l.status NOT IN ('ganho', 'perdido')")->fetchColumn();
$semAcessos = 0;
foreach (crm_db()->query('SELECT marcas FROM onboardings')->fetchAll() as $o) {
    $semAcessos += array_diff_key(CRM_ONBOARDING_ACESSOS, crm_onboarding_marcas($o)['ac']) ? 1 : 0;
}

/* Quem ainda não abriu sobe para o topo da lista */
$esperando = [];
$demais = [];
foreach ($r['clientes'] as $c) {
    $c['espera'] = $c['p_token'] && (int) $c['p_ativa'] === 1 && !$c['p_ultima'] && !in_array($c['status'], ['ganho', 'perdido'], true);
    if ($c['espera']) {
        $esperando[] = $c;
    } else {
        $demais[] = $c;
    }
}
$totalPastas = count($atalhos['arquivos']);
?>
  <section class="bloco" id="clientes">
    <div class="bloco-cab">
      <h2>Propostas e onboarding</h2>
      <p>Abra a página de cada cliente para apresentar. Essas aberturas não contam como leitura dele.</p>
    </div>
    <div class="painel painel-clientes">
      <div class="resumo<?= $semAbrir || $semAcessos ? ' resumo-luz' : '' ?>">
        <dl class="resumo-numeros">
          <div><dt><?= $semAbrir === 1 ? 'proposta enviada que ainda não foi aberta' : 'propostas enviadas que ainda não foram abertas' ?></dt><dd><?= $semAbrir ?></dd></div>
          <div><dt><?= $semAcessos === 1 ? 'cliente com acessos faltando no onboarding' : 'clientes com acessos faltando no onboarding' ?></dt><dd><?= $semAcessos ?></dd></div>
        </dl>
        <div class="generica">
          <h3><a href="../admin/proposta-generica.php">Proposta genérica</a></h3>
          <p>Para indicações e eventos, sem dados de cliente.</p>
          <div class="trilha-acoes">
            <a class="abrir" href="../admin/proposta-generica.php?abrir=1" target="_blank" rel="noopener" aria-label="Apresentar: proposta genérica">Apresentar</a>
            <?php if ($geral['ativa']): ?><button type="button" class="copiar" data-copiar="<?= h(crm_proposta_url($geral['token'])) ?>" aria-label="Copiar link: proposta genérica">Copiar link</button><?php endif; ?>
          </div>
        </div>
      </div>

      <div class="clientes">
        <?php if (!$r['clientes']): ?>
          <div class="clientes-vazio">
            <h3>Nenhum cliente com página ainda</h3>
            <p>A proposta e o onboarding são criados na ficha de cada lead.</p>
            <a class="abrir" href="../admin/index.php">Ir para o funil</a>
          </div>
        <?php endif; ?>
        <?php foreach (array_merge($esperando, $demais) as $c): ?>
          <div class="cliente<?= $c['espera'] ? ' cliente-espera' : '' ?>">
            <a class="cliente-nome" href="../admin/lead.php?id=<?= (int) $c['id'] ?>"><b><?= h($c['empresa']) ?></b><small><?= h($c['nome']) ?></small><small><?= h(CRM_STATUS[$c['status']] ?? '') ?></small></a>
            <div class="trilhas">
              <?php
              if ($c['p_token']) {
                  $ativa = (int) $c['p_ativa'] === 1;
                  $total = count(CRM_PROPOSTA_SECOES);
                  $lido = $c['p_ultima'] ? min((int) $c['secao_max'] + 1, $total) : 0;
                  central_trilha([
                      'nome'     => 'proposta de ' . $c['empresa'],
                      'situacao' => $c['p_ultima'] ? 'Proposta aberta ' . central_quando_abriu($c['p_ultima'])
                          : ($ativa ? 'Proposta ainda não aberta' : 'Proposta não aberta'),
                      'medida'   => !$ativa ? 'link desativado' : ($lido ? 'leu ' . $lido . ' de ' . $total . ' partes' : ''),
                      'rotulo'   => 'Partes da proposta que o cliente leu',
                      'falta'    => '',
                      'max'      => $total,
                      'valor'    => $lido,
                      'espera'   => $c['espera'],
                      'ver'      => crm_proposta_url($c['p_token'], true),
                      'copiar'   => $ativa ? crm_proposta_url($c['p_token']) : '',
                  ]);
              }
              if ($c['o_token']) {
                  $ativa = (int) $c['o_ativa'] === 1;
                  $marcas = crm_onboarding_marcas(['marcas' => $c['marcas']]);
                  $falta = array_values(array_diff_key(CRM_ONBOARDING_ACESSOS, $marcas['ac']));
                  $n = count($falta);
                  $total = count(CRM_ONBOARDING_ACESSOS);
                  $nomes = implode(' · ', array_slice($falta, 0, 3));
                  central_trilha([
                      'nome'     => 'onboarding de ' . $c['empresa'],
                      'situacao' => $n ? 'Onboarding: falta' . ($n === 1 ? ' 1 acesso' : 'm ' . $n . ' acessos') : 'Onboarding com todos os acessos',
                      'medida'   => $ativa ? ($total - $n) . ' de ' . $total : 'link desativado',
                      'rotulo'   => 'Acessos que o cliente já liberou',
                      'falta'    => $n ? $nomes . ($n > 3 ? ' · mais ' . ($n - 3) : '') : '',
                      'max'      => $total,
                      'valor'    => $total - $n,
                      'espera'   => false,
                      'ver'      => crm_onboarding_url($c['o_token'], true),
                      'copiar'   => $ativa ? crm_onboarding_url($c['o_token']) : '',
                  ]);
              }
              ?>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if ($r['total_propostas'] > 12): ?><p class="clientes-pe"><a href="../admin/proposta-generica.php">Ver todas as propostas</a></p><?php endif; ?>
      </div>
    </div>
  </section>

  <section class="bloco" id="arquivos">
    <div class="bloco-cab">
      <h2>Arquivos</h2>
      <p>As pastas ficam onde já estão (Drive, Dropbox, WeTransfer). Aqui entra o link delas.</p>
    </div>
    <div class="arquivos">
      <div class="marca-kit">
        <a class="kit-peca kit-logo" href="../marca/logotipo.svg" download="jpgrowth-logotipo.svg" aria-label="Baixar logotipo em SVG"><span class="m-logo"></span><small>Logotipo</small><small class="kit-baixar">SVG</small></a>
        <a class="kit-peca" href="../marca/icone.svg" download="jpgrowth-icone.svg" aria-label="Baixar ícone em SVG"><span class="m-icone"></span><small>Ícone</small><small class="kit-baixar">SVG</small></a>
        <a class="kit-peca" href="../marca/detalhezinho.svg" download="jpgrowth-estrela.svg" aria-label="Baixar estrela em SVG"><span class="m-estrela"></span><small>Estrela</small><small class="kit-baixar">SVG</small></a>
        <div class="kit-cores" role="group" aria-label="Cores da marca, clique para copiar">
          <button type="button" class="cor cor-vinho" data-copiar="#7A2E33">#7A2E33</button>
          <button type="button" class="cor cor-marrom" data-copiar="#2A1512">#2A1512</button>
          <button type="button" class="cor cor-creme" data-copiar="#E8E3DA">#E8E3DA</button>
        </div>
      </div>

      <div class="painel pastas<?= $totalPastas ? '' : ' pastas-vazia' ?>">
        <?php if ($totalPastas): ?>
          <div class="pastas-cab">
            <h3><?= $totalPastas === 1 ? '1 pasta' : $totalPastas . ' pastas' ?></h3>
            <details class="atalho-novo" name="folha">
              <summary><span class="ao-fechar">Adicionar pasta</span><span class="ao-abrir">Fechar</span></summary>
              <div class="folha"><?php central_form_atalho('arquivos'); ?></div>
            </details>
          </div>
          <?php central_lista_atalhos('arquivos', $atalhos['arquivos']); ?>
        <?php else: ?>
          <h3>Guarde aqui a primeira pasta</h3>
          <p>Criativos, vídeos, contratos: cole o link e ela fica a um clique dos dois.</p>
          <details class="primeira">
            <summary><span class="ao-fechar">Colar um link</span><span class="ao-abrir">Fechar</span></summary>
            <?php central_form_atalho('arquivos'); ?>
          </details>
        <?php endif; ?>
        <?php if ($totalPastas < 4): ?><div class="pastas-3d pastas-3d-<?= $totalPastas ?>"><img src="img/pasta.webp" alt="" width="900" height="900" loading="lazy"></div><?php endif; ?>
      </div>
    </div>
  </section>

  <section class="bloco" id="ferramentas">
    <div class="bloco-cab">
      <h2>Ferramentas</h2>
      <p>O que fica fora daqui e vocês abrem todo dia.</p>
      <details class="atalho-novo" name="folha">
        <summary><span class="ao-fechar">Adicionar ferramenta</span><span class="ao-abrir">Fechar</span></summary>
        <div class="folha"><?php central_form_atalho('ferramentas'); ?></div>
      </details>
    </div>
    <?php if ($atalhos['ferramentas']): ?>
      <?php central_lista_atalhos('ferramentas', $atalhos['ferramentas']); ?>
    <?php else: ?>
      <p class="ferramentas-vazio">Nenhuma ferramenta na lista. Use o botão acima para adicionar a primeira.</p>
    <?php endif; ?>
  </section>
