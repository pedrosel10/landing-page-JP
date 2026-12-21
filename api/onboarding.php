<?php
/* Avisos da página de onboarding:
     {"t": código, "ev": "abriu" | "leu", "secao": id da seção, "seg": segundos na tela}
     {"t": código, "ev": "marcou", "marcas": [[tipo, chave, valor], ...]}
   Quem tem o link pode marcar; por aqui não sai nenhum dado do cliente. */

define('CRM_MODO_API', true);
require __DIR__ . '/../inc/crm.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');

function responder(int $codigo): void
{
    http_response_code($codigo);
    echo json_encode(['ok' => $codigo < 300]);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    responder(405);
}

/* Só aceita avisos vindos do próprio site */
$origem = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origem !== '' && parse_url($origem, PHP_URL_HOST) !== parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) {
    responder(403);
}

$bruto = file_get_contents('php://input', false, null, 0, 6001);
if ($bruto === false || strlen($bruto) > 6000) {
    responder(413);
}
$dados = json_decode($bruto, true);
if (!is_array($dados)) {
    responder(400);
}

/* Uma reunião inteira marcada ao vivo passa de 40 avisos, e o cliente pode dividir o IP */
$ip = crm_chave_ip();
if (crm_contar_tentativas('onboarding', $ip, 3600) >= 600) {
    responder(429);
}
crm_registrar_tentativa('onboarding', $ip);

$onboarding = crm_onboarding_por_token(is_string($dados['t'] ?? null) ? $dados['t'] : '');
if (!$onboarding) {
    responder(404);
}

$evento = $dados['ev'] ?? '';
if ($evento === 'marcou') {
    if (!is_array($dados['marcas'] ?? null)) {
        responder(400);
    }
    crm_onboarding_marcar((int) $onboarding['id'], $dados['marcas']);
    responder(200);
}
if ($evento !== 'abriu' && $evento !== 'leu') {
    responder(400);
}
crm_onboarding_registrar($onboarding, $evento, is_string($dados['secao'] ?? null) ? $dados['secao'] : '',
    is_numeric($dados['seg'] ?? null) ? (int) $dados['seg'] : 0);
responder(200);
