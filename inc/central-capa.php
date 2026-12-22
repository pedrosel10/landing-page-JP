<?php
/* Central, primeira dobra. Recebe $r (crm_central_resumo), $novos e $comCliente de central/index.php */
if (!function_exists('crm_db')) { exit; }

$hora = (int) date('G');
$saudacao = $hora >= 5 && $hora < 12 ? 'Bom dia' : ($hora >= 12 && $hora < 18 ? 'Boa tarde' : 'Boa noite');

/* A régua do dia: quatro casas fixas, nas mesmas colunas dos cartões abaixo.
   Só acende (true) o que pede ação agora. Casa: [link, número, rótulo, acesa] */
$casas = [];
if (!$novos && !$r['atrasadas']) {
    $casas[] = ['../admin/index.php', 'Tudo em dia', 'nenhum lead esperando e nada atrasado', false, 'capa-casa-larga'];
} else {
    $casas[] = ['../admin/index.php?foco=contato', $novos, $novos === 1 ? 'lead esperando contato' : 'leads esperando contato', $novos > 0];
    $casas[] = ['../admin/index.php?foco=atrasadas', $r['atrasadas'], $r['atrasadas'] === 1 ? 'ação atrasada' : 'ações atrasadas', $r['atrasadas'] > 0];
}
$casas[] = ['../admin/lista.php?status=proposta', $comCliente, $comCliente === 1 ? 'proposta com o cliente' : 'propostas com o cliente', false];
if ($r['reuniao']) {
    /* crm_quando devolve "amanhã às 14h30": a hora vira o número, o dia vai para o rótulo */
    $quando = explode(' às ', crm_quando($r['reuniao']['reuniao_em']), 2);
    $casas[] = ['../admin/lead.php?id=' . (int) $r['reuniao']['id'], $quando[1] ?? $quando[0],
        'reunião ' . (isset($quando[1]) ? $quando[0] . ', ' : '') . 'com ' . explode(' ', trim($r['reuniao']['nome']))[0], false];
} else {
    $casas[] = ['', 'Livre', 'nenhuma reunião marcada', false];
}
?>
  <section class="capa">
    <div class="capa-cena" aria-hidden="true">
      <div class="capa-linhas"></div>
      <div class="capa-barras"></div>
    </div>
    <h1 class="letreiro"><span class="so-leitor">Central da J.P.Growth</span><canvas class="capa-nome" data-src="../marca/logotipo.svg" aria-hidden="true"></canvas></h1>
    <div class="capa-cena capa-frente" aria-hidden="true">
      <canvas class="estrela-letras capa-letras"></canvas>
    </div>
    <p class="capa-ola"><b><?= $saudacao ?></b><span><?= h(CRM_DIAS_SEMANA[(int) date('w')]) ?>, <?= h(crm_data_extenso(null)) ?></span></p>
    <ul class="capa-regua" aria-label="O dia de hoje">
      <?php foreach ($casas as $c): ?>
        <?php
        $classe = 'capa-casa' . ($c[3] ? ' acesa' : '') . (isset($c[4]) ? ' ' . $c[4] : '') . ($c[1] === 0 ? ' zerada' : '') . (is_string($c[1]) && !preg_match('/\d/', $c[1]) ? ' em-texto' : '');
        $dentro = '<b>' . h((string) $c[1]) . '</b> <span>' . h($c[2]) . '</span>';
        ?>
        <li class="<?= h($classe) ?>"><?php if ($c[0] !== ''): ?><a href="<?= h($c[0]) ?>"><?= $dentro ?><svg viewBox="0 0 34 34" aria-hidden="true"><circle cx="17" cy="17" r="16.5"/><path d="M11.5 17h11m-4.6-4.6 4.6 4.6-4.6 4.6"/></svg></a><?php else: ?><div><?= $dentro ?></div><?php endif; ?></li>
      <?php endforeach; ?>
    </ul>
    <script src="assets/estrela-letras.js?v=4" defer></script>
  </section>
