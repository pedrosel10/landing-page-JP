<?php
/* Visual do e-mail de lead novo. Tabelas e estilos na própria tag porque Gmail e
   Outlook ignoram quase todo o CSS de página. O topo (marca/email-topo.png) é
   carregado do site e tem link: embutido, o Gmail mostraria como anexo. */

function crm_email_lead_html(array $lead, string $url, bool $teste): string
{
    $fonte = "font-family:'Inter Tight',Inter,'Helvetica Neue',Helvetica,Arial,sans-serif;";
    $nivel = CRM_QUALIFICACAO[$lead['qualificacao']] ?? $lead['qualificacao'];
    $cores = ['mql' => ['#7A2E33', '#FBF9F5'], 'sql' => ['#7A2E33', '#FBF9F5'], 'lead' => ['#E8E3DA', '#1E1412']];
    list($fundo, $texto) = $cores[$lead['qualificacao']] ?? ['#EFEAE2', '#6B5F58'];
    $pontos = max(0, min(100, (int) $lead['pontuacao']));
    $rotulo = $fonte . 'font-size:12px;line-height:16px;color:#7D7168;';
    $forte = $fonte . 'font-size:17px;line-height:23px;font-weight:600;color:#1E1412;';
    $campanha = implode(' / ', array_filter([$lead['utm_source'], $lead['utm_campaign'], $lead['utm_content']], 'strlen'));
    $link = function (string $href, string $rotuloLink): string {
        return '<a href="' . h($href) . '" style="color:#7A2E33;text-decoration:none;">' . h($rotuloLink) . '</a>';
    };

    /* Os dois números que mais pesam na decisão */
    $destaque = function (string $nome, string $valor) use ($rotulo, $forte): string {
        return '<td class="num" width="48%" valign="top" style="padding:16px 18px;background:#F1EDE6;border-radius:14px;">'
            . '<div style="' . $rotulo . '">' . h($nome) . '</div><div class="numv" style="' . $forte . 'padding-top:4px;">' . h($valor) . '</div></td>';
    };
    $faturamento = preg_replace('/ por mês$/u', '', CRM_FATURAMENTO[$lead['faturamento']] ?? 'Não informado');
    $verba = preg_replace('/ em anúncios$/u', '', CRM_INVESTIMENTO[$lead['investimento']] ?? 'Não informada');

    $linhas = [
        'WhatsApp' => $link(crm_link_whatsapp((string) $lead['whatsapp']), (string) $lead['whatsapp']),
        'E-mail' => $link('mailto:' . $lead['email'], (string) $lead['email']),
        'Site ou Instagram' => h($lead['site_instagram']),
        'Papel na empresa' => h(CRM_CARGO[$lead['cargo']] ?? ''),
        'Quem atende os contatos' => h(CRM_ATENDIMENTO[$lead['atendimento']] ?? ''),
        'Assessoria a partir de ' . crm_encaixe_preco_texto($lead) => h(CRM_ENCAIXE[$lead['encaixe']] ?? ''),
        'Campanha' => h($campanha),
    ];
    $tabela = '';
    foreach ($linhas as $nome => $valor) {
        if ($valor !== '') {
            $tabela .= '<tr><td class="lin" width="42%" valign="top" style="' . $fonte . 'font-size:14px;line-height:20px;color:#7D7168;padding:12px 12px 12px 0;border-top:1px solid #E3DCD1;">' . h($nome) . '</td>'
                . '<td class="lin val" valign="top" style="' . $fonte . 'font-size:14px;line-height:20px;font-weight:500;color:#1E1412;padding:12px 0;border-top:1px solid #E3DCD1;word-break:break-word;">' . $valor . '</td></tr>';
        }
    }
    $barra = $pontos > 0 ? '<td width="' . $pontos . '%" height="6" style="background:#7A2E33;border-radius:6px;font-size:0;line-height:0;">&nbsp;</td>' : '';
    $barra .= $pontos < 100 ? '<td height="6" style="font-size:0;line-height:0;">&nbsp;</td>' : '';

    ob_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="color-scheme" content="light only">
<meta name="supported-color-schemes" content="light only">
<title>Novo lead</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600&display=swap');
@media (max-width:520px){
  .fora{padding:0 !important}
  .cartao{border-radius:0 !important}
  .pad{padding-left:22px !important;padding-right:22px !important}
  .nome{font-size:28px !important;line-height:32px !important}
  .num{padding:14px !important}
  .numv{font-size:15px !important;line-height:21px !important}
  .bt{display:block !important;width:100% !important;box-sizing:border-box !important}
  .btc{display:block !important;width:100% !important;padding:0 0 10px 0 !important}
}
</style>
</head>
<body style="margin:0;padding:0;background:#E8E3DA;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;"><?= h("{$faturamento} de faturamento, verba de {$verba}. " . (CRM_DESAFIO[$lead['desafio']] ?? '')) ?></div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#E8E3DA" style="background:#E8E3DA;"><tr><td class="fora" align="center" style="padding:32px 16px;">
<table role="presentation" class="cartao" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#FBF9F5" style="max-width:600px;background:#FBF9F5;border-radius:20px;overflow:hidden;">
  <tr><td bgcolor="#2A1512" style="background:#2A1512;font-size:0;line-height:0;"><a href="<?= h($url) ?>" style="display:block;text-decoration:none;"><img src="<?= h(crm_base_url()) ?>/marca/email-topo.png" width="600" alt="J.P.Growth" style="display:block;width:100%;height:auto;border:0;color:#F1ECE4;font:600 20px/60px Arial,sans-serif;"></a></td></tr>
<?php if ($teste): ?>
  <tr><td class="pad" style="<?= $fonte ?>background:#F1EDE6;padding:12px 36px;font-size:13px;line-height:18px;color:#4B403B;">Este é um teste. O lead abaixo não existe.</td></tr>
<?php endif; ?>
  <tr><td class="pad" style="padding:34px 36px 0;">
    <div style="<?= $fonte ?>font-size:14px;line-height:20px;color:#7D7168;">Novo lead pelo site, <?= h(crm_data($lead['criado_em'] ?? crm_agora())) ?></div>
    <div class="nome" style="<?= $fonte ?>font-size:34px;line-height:38px;font-weight:600;letter-spacing:-.8px;color:#1E1412;padding-top:8px;"><?= h($lead['nome']) ?></div>
    <div style="<?= $fonte ?>font-size:17px;line-height:24px;color:#4B403B;padding-top:6px;"><?= h($lead['empresa']) ?><?= $lead['segmento'] !== '' ? ' <span style="color:#7D7168;">· ' . h($lead['segmento']) . '</span>' : '' ?></div>
  </td></tr>
  <tr><td class="pad" style="padding:22px 36px 0;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
      <td><span style="<?= $fonte ?>display:inline-block;background:<?= $fundo ?>;color:<?= $texto ?>;font-size:13px;line-height:18px;font-weight:600;padding:5px 13px;border-radius:99px;"><?= h($nivel) ?></span></td>
      <td align="right" style="<?= $fonte ?>font-size:14px;line-height:20px;color:#7D7168;"><b style="color:#1E1412;font-weight:600;"><?= $pontos ?></b> de 100 pontos</td>
    </tr></table>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:12px;background:#E8E3DA;border-radius:6px;"><tr><?= $barra ?></tr></table>
  </td></tr>
  <tr><td class="pad" style="padding:26px 36px 0;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%"><tr>
      <td class="btc" width="50%" style="padding-right:6px;"><a class="bt" href="<?= h(crm_link_whatsapp((string) $lead['whatsapp'])) ?>" style="<?= $fonte ?>display:block;text-align:center;background:#7A2E33;border:1px solid #7A2E33;color:#FBF9F5;font-size:15px;line-height:20px;font-weight:600;text-decoration:none;padding:14px 12px;border-radius:99px;">Chamar no WhatsApp</a></td>
      <td class="btc" width="50%" style="padding-left:6px;"><a class="bt" href="<?= h($url) ?>" style="<?= $fonte ?>display:block;text-align:center;border:1px solid #CFC5B8;color:#1E1412;font-size:15px;line-height:20px;font-weight:600;text-decoration:none;padding:14px 12px;border-radius:99px;">Abrir ficha no CRM</a></td>
    </tr></table>
  </td></tr>
  <tr><td class="pad" style="padding:28px 36px 0;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
      <?= $destaque('Faturamento por mês', (string) $faturamento) ?>
      <td width="4%" style="font-size:0;">&nbsp;</td>
      <?= $destaque('Verba de anúncios', (string) $verba) ?>
    </tr></table>
  </td></tr>
  <tr><td class="pad" style="padding:28px 36px 0;">
    <div style="<?= $rotulo ?>">Principal desafio</div>
    <div style="<?= $fonte ?>font-size:20px;line-height:27px;font-weight:500;letter-spacing:-.2px;color:#1E1412;padding-top:6px;"><?= h(CRM_DESAFIO[$lead['desafio']] ?? 'Não informado') ?></div>
<?php if ($lead['objetivo'] !== ''): ?>
    <div style="<?= $rotulo ?>padding-top:18px;">O que quer melhorar</div>
    <div style="<?= $fonte ?>font-size:15px;line-height:23px;color:#4B403B;padding-top:4px;"><?= nl2br(h($lead['objetivo'])) ?></div>
<?php endif; ?>
  </td></tr>
  <tr><td class="pad" style="padding:28px 36px 30px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><?= $tabela ?></table>
  </td></tr>
</table>
<div style="<?= $fonte ?>font-size:12px;line-height:18px;color:#7D7168;padding:18px 20px 8px;"><?= $teste ? 'Aviso automático do CRM.' : 'Para falar com o lead por e-mail, é só responder esta mensagem.' ?></div>
</td></tr></table>
</body>
</html>
<?php
    return trim((string) ob_get_clean());
}
