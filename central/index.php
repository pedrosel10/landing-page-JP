<?php
/* Central da J.P.Growth: um lugar só para chegar em tudo. */

require __DIR__ . '/../inc/crm.php';
$usuario = crm_exigir_login();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    crm_verificar_post();
    $acao = (string) ($_POST['acao'] ?? '');
    $grupo = (string) ($_POST['grupo'] ?? '');
    $grupo = isset(CRM_ATALHOS_GRUPOS[$grupo]) ? $grupo : 'arquivos';
    if ($acao === 'atalho_salvar') {
        $id = (int) ($_POST['id'] ?? 0);
        $erro = crm_atalho_salvar($id, $_POST);
        if ($erro !== '') {
            crm_aviso($erro, 'erro');
        } else {
            crm_aviso($id > 0 ? 'Atalho atualizado.' : 'Atalho adicionado.');
        }
    } elseif ($acao === 'atalho_excluir') {
        crm_atalho_excluir((int) ($_POST['id'] ?? 0));
        crm_aviso('Atalho removido.');
    }
    header('Location: index.php#' . $grupo);
    exit;
}

$r = crm_central_resumo();
$atalhos = crm_atalhos();
$geral = crm_proposta_geral_garantir();
$novos = $r['etapas']['novo'];
$comCliente = $r['etapas']['proposta'];

/* Até quatro atalhos direto no cartão, sem precisar rolar a página */
function central_links_rapidos(array $itens): string
{
    $html = '';
    foreach (array_slice($itens, 0, 4) as $a) {
        $html .= '<a href="' . h($a['url']) . '" target="_blank" rel="noopener noreferrer">' . h($a['nome']) . '</a>';
    }
    return $html;
}

crm_topo('Central', $usuario, 'pagina-central');
?>
<main class="central">

  <?php require __DIR__ . '/../inc/central-capa.php'; ?>

  <section class="caminhos" aria-label="Para onde ir">
    <article class="caminho caminho-largo caminho-crm<?= $novos ? ' quente' : '' ?>">
      <img src="img/funil.webp" alt="" width="450" height="450">
      <div class="caminho-texto">
        <h2><a href="../admin/index.php">CRM</a></h2>
        <ol class="mini-funil">
          <?php foreach ($r['etapas'] as $etapa => $n): ?>
            <li><b><?= $n ?></b><span><?= h(CRM_STATUS[$etapa]) ?></span></li>
          <?php endforeach; ?>
        </ol>
        <p class="caminho-links"><a href="../admin/index.php">Funil</a><a href="../admin/lista.php">Lista de leads</a><a href="../admin/integracoes.php">Integrações</a><a href="../admin/exportar.php">Baixar CSV</a></p>
      </div>
    </article>

    <article class="caminho">
      <img src="img/proposta.webp" alt="" width="450" height="450" loading="lazy">
      <div class="caminho-texto">
        <h2><a href="../admin/proposta-generica.php">Propostas</a></h2>
        <p><?= $r['aberta']
            ? h($r['aberta']['empresa']) . ' abriu ' . h(crm_tempo_relativo($r['aberta']['ultima_visita'])) . '.'
            : ($r['total_propostas'] ? $r['total_propostas'] . ' gerada' . ($r['total_propostas'] === 1 ? '' : 's') . ', nenhuma aberta ainda.' : 'Gere a primeira na ficha do lead.') ?></p>
        <p class="caminho-links"><a href="../admin/proposta-generica.php?abrir=1" target="_blank" rel="noopener">Apresentar a genérica</a><a href="#clientes">Por cliente</a></p>
      </div>
    </article>

    <article class="caminho">
      <img src="img/chave.webp" alt="" width="450" height="450" loading="lazy">
      <div class="caminho-texto">
        <h2><a href="#clientes">Onboarding</a></h2>
        <p><?= $r['total_onboardings'] ? $r['total_onboardings'] . ' cliente' . ($r['total_onboardings'] === 1 ? '' : 's') . ' com a página criada.' : 'A página da reunião de início sai da ficha do lead.' ?></p>
        <p class="caminho-links"><a href="#clientes">Por cliente</a><a href="../admin/onboarding-exemplo.php" target="_blank" rel="noopener">Ver o modelo</a></p>
      </div>
    </article>

    <article class="caminho">
      <img src="img/pasta.webp" alt="" width="450" height="450" loading="lazy">
      <div class="caminho-texto">
        <h2><a href="#arquivos">Arquivos</a></h2>
        <p>Logos, cores e as pastas que vocês cadastrarem.</p>
        <p class="caminho-links"><?= central_links_rapidos($atalhos['arquivos']) ?><a href="#arquivos"><?= $atalhos['arquivos'] ? 'Ver tudo' : 'Abrir arquivos' ?></a></p>
      </div>
    </article>

    <article class="caminho">
      <img src="img/janela.webp" alt="" width="450" height="450" loading="lazy">
      <div class="caminho-texto">
        <h2><a href="../" target="_blank" rel="noopener">Site</a></h2>
        <p>A página de captação que está no ar.</p>
        <p class="caminho-links"><a href="../" target="_blank" rel="noopener">Abrir o site</a><a href="../?v=b" target="_blank" rel="noopener">Versão B</a><a href="../#formulario" target="_blank" rel="noopener">Formulário</a><a href="../privacidade.html" target="_blank" rel="noopener">Privacidade</a></p>
      </div>
    </article>

    <article class="caminho caminho-largo">
      <img src="img/engrenagem.webp" alt="" width="450" height="450" loading="lazy">
      <div class="caminho-texto">
        <h2><a href="#ferramentas">Ferramentas</a></h2>
        <p>Meta, Google, Clarity e o que mais vocês usam.</p>
        <p class="caminho-links"><?= central_links_rapidos($atalhos['ferramentas']) ?><a href="#ferramentas">Editar lista</a></p>
      </div>
    </article>
  </section>

  <?php require __DIR__ . '/../inc/central-listas.php'; ?>

  <?php require __DIR__ . '/../inc/central-mes.php'; ?>
</main>
<?php crm_rodape();
