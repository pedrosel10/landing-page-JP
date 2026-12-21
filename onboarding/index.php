<?php
/* Onboarding do cliente: /onboarding/?t=CÓDIGO
   O código vem da ficha do lead no CRM. Sem código válido (ou com o link
   desativado), a página responde "não encontrado" e não revela nada.
   ?previa=1 é o "Abrir para apresentar" da ficha: salva as marcações, mas não
   conta como abertura do cliente. */

require __DIR__ . '/../inc/crm.php';

$onboarding = crm_onboarding_por_token(is_string($_GET['t'] ?? null) ? $_GET['t'] : '');
$lead = null;
if ($onboarding) {
    $st = crm_db()->prepare('SELECT * FROM leads WHERE id = ?');
    $st->execute([$onboarding['lead_id']]);
    $lead = $st->fetch() ?: null;
}

if (!$onboarding || !$lead) {
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('Referrer-Policy: no-referrer');
    header('Cache-Control: no-store');
    ?><!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow"><title>Onboarding não encontrado · J.P.Growth</title>
<style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:#EEE9E1;color:#1E1412;font:16px/1.5 system-ui,sans-serif;padding:24px}main{max-width:420px}h1{font-size:28px;letter-spacing:-.03em;margin:0 0 8px}p{color:#5E514B;margin:0 0 6px}a{color:#7A2E33}</style>
</head><body><main><h1>Onboarding não encontrado</h1>
<p>O link pode ter sido digitado errado ou não estar mais ativo.</p>
<p>Fale com a equipe da J.P.Growth pelo <a href="mailto:contato@pedroselestrim.com">contato@pedroselestrim.com</a> e mandamos um link novo.</p>
</main></body></html>
<?php
    exit;
}

$dados = crm_onboarding_dados($onboarding, $lead, isset($_GET['previa']));
crm_onboarding_mostrar($dados, 'Onboarding · ' . $dados['empresa'] . ' · J.P.Growth');
