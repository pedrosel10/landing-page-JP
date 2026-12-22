<?php
/* Rodapé do painel (Central e CRM): dunas, todos os caminhos e o monograma.
   Uso: require_once 'inc/rodape.php'; crm_rodape_painel(); antes de crm_rodape().
   Os caminhos valem para telas em /central e em /admin. CSS: central/assets/rodape.css */

if (!function_exists('crm_db')) { exit; }

if (!function_exists('crm_rodape_painel')) {
    function crm_rodape_painel(): void
    {
        $d = crm_db()->query('SELECT MAX(criado_em) lead, MAX(atualizado_em) mudanca FROM leads')->fetch();
        $colunas = [
            'CRM' => [
                ['../admin/index.php', 'Funil'],
                ['../admin/lista.php', 'Leads'],
                ['../admin/proposta-generica.php', 'Propostas'],
                ['../admin/exportar.php', 'Baixar CSV'],
            ],
            'Central' => [
                ['../central/index.php', 'Início'],
                ['../central/index.php#clientes', 'Clientes'],
                ['../central/index.php#arquivos', 'Arquivos'],
                ['../central/index.php#ferramentas', 'Ferramentas'],
            ],
            'No ar' => [
                ['../', 'Site', true],
                ['../#formulario', 'Formulário', true],
                ['../privacidade.html', 'Privacidade', true],
            ],
            'Painel' => [
                ['../admin/integracoes.php', 'Integrações'],
                ['../central/conta.php', 'Conta'],
            ],
        ];
        ?>
<footer class="rodape">
  <img class="rodape-dunas" src="../central/img/<?= crm_tema() === 'claro' ? 'areia-claro' : 'dunas' ?>.webp" alt="" width="2400" height="1000">
  <div class="rodape-base">
    <span class="rodape-marca" aria-hidden="true"></span>
    <a class="rodape-logo" href="../central/index.php" aria-label="J.P.Growth, voltar para a Central"><span class="m-logo"></span></a>
    <nav class="rodape-caminhos" aria-label="Rodapé">
      <?php foreach ($colunas as $titulo => $links): ?>
      <div>
        <h2><?= h($titulo) ?></h2>
        <ul>
          <?php foreach ($links as $l): ?>
          <li><a href="<?= h($l[0]) ?>"<?= empty($l[2]) ? '' : ' target="_blank" rel="noopener"' ?>><?= h($l[1]) ?></a></li>
          <?php endforeach; ?>
          <?php if ($titulo === 'Painel'): ?>
          <li><form method="post" action="../central/sair.php"><?= crm_csrf_campo() ?><button type="submit">Sair</button></form></li>
          <?php endif; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </nav>
    <div class="rodape-fim">
      <a class="rodape-subir" href="#">Voltar ao topo</a>
      <p><?php if (!empty($d['lead'])): ?>Último lead: <?= h(crm_tempo_relativo($d['lead'])) ?>.<br>Última mudança no CRM: <?= h(crm_tempo_relativo((string) $d['mudanca'])) ?>.<?php else: ?>Nenhum lead recebido ainda.<?php endif; ?></p>
    </div>
  </div>
</footer>
<?php
    }
}
