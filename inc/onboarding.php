<?php
/* Onboarding de cada cliente (reunião de início da operação).
   A página /onboarding/?t=CÓDIGO funciona como a da proposta: o link é secreto,
   sai da ficha do lead e pode ser trocado ou desativado a qualquer momento.
   A diferença: o que é marcado na página (acessos liberados, temas conversados e
   números da calculadora) fica salvo aqui, e a ficha mostra o que falta. */

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(404);
    exit;
}

/* Seções da página, na ordem (precisam bater com os id das seções do modelo) */
const CRM_ONBOARDING_SECOES = [
    'inicio' => 'Capa', 'pauta' => 'Pauta', 'quem' => 'Quem está na mesa', 'expectativas' => 'Expectativas',
    'cronograma' => 'Cronograma', 'pitch' => 'Pitch de elevador', 'empresa' => 'Sobre a empresa',
    'numeros' => 'Os números', 'comercial' => 'Comercial', 'publico' => 'Público', 'concorrencia' => 'Concorrência',
    'marca' => 'Marca e materiais', 'acessos' => 'Acessos', 'ritmo' => 'Ritmo da operação',
    'passos' => 'Próximos passos', 'fim' => 'Encerramento',
];

/* Acessos (mesmos códigos da lista ACESSOS do modelo) */
const CRM_ONBOARDING_ACESSOS = [
    'meta_ads' => 'Meta: conta de anúncios', 'meta_pagina' => 'Meta: página e Instagram', 'meta_pixel' => 'Meta: pixel',
    'google_ads' => 'Google Ads', 'ga4' => 'Google Analytics 4', 'gtm' => 'Google Tag Manager',
    'search_console' => 'Search Console', 'site' => 'Site ou hospedagem', 'perfil_google' => 'Perfil da Empresa no Google',
    'crm' => 'CRM ou planilha de vendas', 'whatsapp' => 'Grupo no WhatsApp', 'drive' => 'Pasta de materiais',
];

/* Cadernos de perguntas: [nome, quantos temas] (mesma quantidade da lista CADERNOS do modelo) */
const CRM_ONBOARDING_CADERNOS = [
    'empresa' => ['Empresa', 10], 'numeros' => ['Números', 6], 'comercial' => ['Comercial', 8], 'publico' => ['Público', 8],
];

const CRM_ONBOARDING_NUMEROS = [
    'meta' => 'Meta de faturamento', 'ticket' => 'Ticket médio', 'fechamento' => 'Fechamento',
    'qualificacao' => 'Contatos com perfil', 'cpl' => 'Custo por contato',
];

function crm_onboarding_do_lead(int $leadId): ?array
{
    $st = crm_db()->prepare('SELECT * FROM onboardings WHERE lead_id = ?');
    $st->execute([$leadId]);
    $o = $st->fetch();
    return $o ?: null;
}

/* Só devolve onboarding ativo e com código no formato certo */
function crm_onboarding_por_token(string $token): ?array
{
    if (!preg_match('/^[a-f0-9]{32}$/', $token)) {
        return null;
    }
    $st = crm_db()->prepare('SELECT * FROM onboardings WHERE token = ? AND ativa = 1');
    $st->execute([$token]);
    $o = $st->fetch();
    return $o ?: null;
}

/* Sugestão para o formulário: usa o nome e a empresa da proposta, se houver */
function crm_onboarding_sugestao(array $lead, ?array $proposta): array
{
    $padrao = crm_proposta_padrao_lead($lead);
    $nome = trim((string) ($proposta['nome'] ?? ''));
    $empresa = trim((string) ($proposta['empresa'] ?? ''));
    return [
        'nome'             => $nome !== '' ? $nome : $padrao['nome'],
        'empresa'          => $empresa !== '' ? $empresa : $padrao['empresa'],
        'data_reuniao'     => date('Y-m-d'),
        'data_diagnostico' => '',
        'prazo_acessos'    => '48 horas',
        'decisor'          => (string) $lead['nome'],
        'ponto_focal' => '', 'aprova_criativos' => '', 'atende_leads' => '', 'financeiro' => '',
    ];
}

function crm_onboarding_campos(array $post): array
{
    $data = function ($valor): string {
        $valor = is_string($valor) ? $valor : '';
        return preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $valor, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1]) ? $valor : '';
    };
    return [
        'nome'             => crm_texto($post['nome'] ?? '', 60),
        'empresa'          => crm_texto($post['empresa'] ?? '', 120),
        'data_reuniao'     => $data($post['data_reuniao'] ?? ''),
        'data_diagnostico' => $data($post['data_diagnostico'] ?? ''),
        'prazo_acessos'    => crm_texto($post['prazo_acessos'] ?? '', 40) ?: '48 horas',
        'decisor'          => crm_texto($post['decisor'] ?? '', 80),
        'ponto_focal'      => crm_texto($post['ponto_focal'] ?? '', 80),
        'aprova_criativos' => crm_texto($post['aprova_criativos'] ?? '', 80),
        'atende_leads'     => crm_texto($post['atende_leads'] ?? '', 80),
        'financeiro'       => crm_texto($post['financeiro'] ?? '', 80),
    ];
}

/* Cria ou atualiza (o link e as marcações continuam os mesmos ao atualizar) */
function crm_onboarding_salvar(int $leadId, array $campos, string $autor): void
{
    $db = crm_db();
    $agora = crm_agora();
    $atual = crm_onboarding_do_lead($leadId);
    if ($atual) {
        $sets = [];
        $args = [];
        foreach ($campos as $coluna => $valor) {
            $sets[] = "$coluna = ?";
            $args[] = $valor;
        }
        $args[] = $agora;
        $args[] = $atual['id'];
        $db->prepare('UPDATE onboardings SET ' . implode(', ', $sets) . ', atualizado_em = ? WHERE id = ?')->execute($args);
        crm_nota($leadId, $autor, 'Onboarding atualizado (o link continua o mesmo).');
        return;
    }
    $campos += [
        'lead_id' => $leadId, 'token' => crm_proposta_token(), 'ativa' => 1,
        'criado_em' => $agora, 'atualizado_em' => $agora, 'criado_por' => $autor,
    ];
    $colunas = array_keys($campos);
    $db->prepare('INSERT INTO onboardings (' . implode(', ', $colunas) . ') VALUES ('
        . implode(', ', array_fill(0, count($colunas), '?')) . ')')->execute(array_values($campos));
    crm_nota($leadId, $autor, 'Onboarding gerado.');
}

function crm_onboarding_novo_link(int $leadId, string $autor): void
{
    crm_db()->prepare('UPDATE onboardings SET token = ?, ativa = 1, atualizado_em = ? WHERE lead_id = ?')
        ->execute([crm_proposta_token(), crm_agora(), $leadId]);
    crm_nota($leadId, $autor, 'Link do onboarding trocado. O link antigo não abre mais.');
}

function crm_onboarding_ativar(int $leadId, bool $ativa, string $autor): void
{
    crm_db()->prepare('UPDATE onboardings SET ativa = ?, atualizado_em = ? WHERE lead_id = ?')
        ->execute([$ativa ? 1 : 0, crm_agora(), $leadId]);
    crm_nota($leadId, $autor, $ativa ? 'Link do onboarding reativado.' : 'Link do onboarding desativado.');
}

function crm_onboarding_url(string $token, bool $previa = false): string
{
    return crm_pagina_url('onboarding', $token, $previa);
}

/* Marcações salvas, sempre no formato {ac: {id: true}, cad: {nome: [0, 2]}, numeros: {meta: 1}} */
function crm_onboarding_marcas(array $o): array
{
    $m = json_decode((string) ($o['marcas'] ?? ''), true);
    $m = is_array($m) ? $m : [];
    return [
        'ac'      => isset($m['ac']) && is_array($m['ac']) ? $m['ac'] : [],
        'cad'     => isset($m['cad']) && is_array($m['cad']) ? $m['cad'] : [],
        'numeros' => isset($m['numeros']) && is_array($m['numeros']) ? $m['numeros'] : [],
    ];
}

/* Dados que a página recebe. Nada de telefone, e-mail do lead ou origem. */
function crm_onboarding_dados(array $o, array $lead, bool $previa): array
{
    $padrao = crm_proposta_padrao_lead($lead);
    $marcas = crm_onboarding_marcas($o);
    return [
        'exemplo'          => false,
        'nome'             => trim((string) $o['nome']) !== '' ? $o['nome'] : $padrao['nome'],
        'empresa'          => trim((string) $o['empresa']) !== '' ? $o['empresa'] : $padrao['empresa'],
        'data'             => crm_data_extenso($o['data_reuniao'] !== '' ? $o['data_reuniao'] : $o['criado_em']),
        'prazo_acessos'    => $o['prazo_acessos'],
        'data_diagnostico' => $o['data_diagnostico'] !== '' ? preg_replace('/ de \d{4}$/', '', crm_data_extenso($o['data_diagnostico'])) : '',
        'email_acessos'    => crm_config('onboarding_email'),
        'meta_bm_id'       => crm_config('onboarding_meta_bm'),
        'pessoas'          => [
            'decisor' => $o['decisor'], 'ponto_focal' => $o['ponto_focal'], 'aprova_criativos' => $o['aprova_criativos'],
            'atende_leads' => $o['atende_leads'], 'financeiro' => $o['financeiro'],
        ],
        'numeros'          => (object) [],
        'marcas'           => ['ac' => (object) $marcas['ac'], 'cad' => (object) $marcas['cad'], 'numeros' => (object) $marcas['numeros']],
        /* "conta" desligado: apresentar na reunião salva as marcações, mas não conta como abertura do cliente */
        'servidor'         => ['t' => $o['token'], 'url' => '../api/onboarding.php', 'conta' => !$previa],
    ];
}

function crm_onboarding_mostrar(array $dados, string $titulo): void
{
    $nonce = base64_encode(random_bytes(16));
    crm_proposta_cabecalhos($nonce);
    if (!defined('CRM_ONBOARDING_MODELO')) {
        define('CRM_ONBOARDING_MODELO', true);
    }
    $onboardingJson = crm_proposta_json($dados);
    $paginaTitulo = $titulo;
    require __DIR__ . '/onboarding-modelo.php';
}

/* Aplica as mudanças vindas da página, uma a uma, dentro de uma transação: se o
   cliente e um sócio marcarem ao mesmo tempo, uma marcação não apaga a outra.
   Cada mudança é [tipo, chave, valor]; o que não for conhecido é ignorado. */
function crm_onboarding_marcar(int $onboardingId, array $mudancas): void
{
    $db = crm_db();
    $db->exec('BEGIN IMMEDIATE');
    try {
        $st = $db->prepare('SELECT * FROM onboardings WHERE id = ?');
        $st->execute([$onboardingId]);
        $o = $st->fetch();
        if (!$o) {
            $db->exec('ROLLBACK');
            return;
        }
        $m = crm_onboarding_marcas($o);
        $antes = count($m['ac']);
        foreach (array_slice($mudancas, 0, 60) as $x) {
            if (!is_array($x) || !isset($x[0], $x[1]) || !is_string($x[0]) || !is_string($x[1])) {
                continue;
            }
            $chave = $x[1];
            $valor = $x[2] ?? null;
            if ($x[0] === 'ac' && isset(CRM_ONBOARDING_ACESSOS[$chave])) {
                if ($valor === true) {
                    $m['ac'][$chave] = true;
                } else {
                    unset($m['ac'][$chave]);
                }
            } elseif ($x[0] === 'cad' && preg_match('/^([a-z]+):(\d{1,2})$/', $chave, $p)
                && isset(CRM_ONBOARDING_CADERNOS[$p[1]]) && (int) $p[2] < CRM_ONBOARDING_CADERNOS[$p[1]][1]) {
                $lista = array_diff($m['cad'][$p[1]] ?? [], [(int) $p[2]]);
                if ($valor === true) {
                    $lista[] = (int) $p[2];
                }
                sort($lista);
                $m['cad'][$p[1]] = array_values($lista);
            } elseif ($x[0] === 'numeros' && isset(CRM_ONBOARDING_NUMEROS[$chave]) && (is_int($valor) || is_float($valor))) {
                $m['numeros'][$chave] = max(0, min($valor, 1000000000));
            }
        }
        $agora = crm_agora();
        $db->prepare('UPDATE onboardings SET marcas = ?, marcas_em = ? WHERE id = ?')
            ->execute([json_encode($m), $agora, $onboardingId]);
        $total = count(CRM_ONBOARDING_ACESSOS);
        $completou = $antes < $total && count($m['ac']) === $total && empty($o['acessos_em']);
        if ($completou) {
            $db->prepare('UPDATE onboardings SET acessos_em = ? WHERE id = ?')->execute([$agora, $onboardingId]);
            crm_nota((int) $o['lead_id'], 'sistema', 'Onboarding: todos os acessos foram marcados como liberados.');
        }
        $db->exec('COMMIT');
    } catch (Throwable $e) {
        $db->exec('ROLLBACK');
        throw $e;
    }
}

/* Leitura do cliente: "abriu" (1x por aba) ou "leu" (seção e tempo) */
function crm_onboarding_registrar(array $o, string $evento, string $secao, int $segundos): void
{
    $indice = (int) array_search($secao, array_keys(CRM_ONBOARDING_SECOES), true);
    $agora = crm_agora();
    $db = crm_db();
    if ($evento === 'abriu') {
        $db->prepare('UPDATE onboardings SET visitas = visitas + 1, primeira_visita = COALESCE(primeira_visita, ?),
            ultima_visita = ?, secao_max = MAX(secao_max, ?) WHERE id = ?')->execute([$agora, $agora, $indice, $o['id']]);
        if (empty($o['primeira_visita'])) {
            crm_nota((int) $o['lead_id'], 'sistema', 'O cliente abriu o onboarding pela primeira vez.');
        }
        return;
    }
    $db->prepare('UPDATE onboardings SET secao_max = MAX(secao_max, ?), tempo_total = tempo_total + ?, ultima_visita = ? WHERE id = ?')
        ->execute([$indice, max(0, min($segundos, 3600)), $agora, $o['id']]);
}
