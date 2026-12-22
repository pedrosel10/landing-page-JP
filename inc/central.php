<?php
/* Central da J.P.Growth: a página interna que leva a tudo (CRM, propostas,
   onboarding, site, arquivos e ferramentas). O login é dela e vale para o CRM.
   ATENÇÃO: o servidor roda PHP 7.4 (não use funções exclusivas do PHP 8). */

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(404);
    exit;
}

/* Grupos de atalhos que vocês mesmos cadastram na Central */
const CRM_ATALHOS_GRUPOS = [
    'arquivos'    => 'Arquivos',
    'ferramentas' => 'Ferramentas',
];

const CRM_DIAS_SEMANA = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];

/* --------------------------------------------------------------- atalhos */

function crm_atalhos(): array
{
    $grupos = array_fill_keys(array_keys(CRM_ATALHOS_GRUPOS), []);
    foreach (crm_db()->query('SELECT * FROM atalhos ORDER BY nome COLLATE NOCASE, id')->fetchAll() as $a) {
        if (isset($grupos[$a['grupo']])) {
            $grupos[$a['grupo']][] = $a;
        }
    }
    return $grupos;
}

/* Cria (id 0) ou edita um atalho. Devolve o erro, ou '' se deu certo. */
function crm_atalho_salvar(int $id, array $post): string
{
    $grupo = (string) ($post['grupo'] ?? '');
    $nome = crm_texto($post['nome'] ?? '', 60);
    $url = trim((string) ($post['url'] ?? ''));
    if ($url !== '' && !preg_match('~^[a-z][a-z0-9+.-]*:~i', $url)) {
        $url = 'https://' . $url;
    }
    if (!isset(CRM_ATALHOS_GRUPOS[$grupo])) {
        return 'Escolha onde o atalho aparece.';
    }
    if ($nome === '') {
        return 'Dê um nome ao atalho.';
    }
    /* Só http(s): impede links do tipo javascript: na página de quem está logado */
    if (strlen($url) > 1000 || !preg_match('~^https?://[^\s/]+~i', $url) || !filter_var($url, FILTER_VALIDATE_URL)) {
        return 'O link não parece válido. Copie o endereço inteiro, começando com https://.';
    }
    $dados = [$grupo, $nome, $url, crm_texto($post['descricao'] ?? '', 90)];
    if ($id > 0) {
        crm_db()->prepare('UPDATE atalhos SET grupo = ?, nome = ?, url = ?, descricao = ? WHERE id = ?')
            ->execute(array_merge($dados, [$id]));
    } else {
        crm_db()->prepare('INSERT INTO atalhos (grupo, nome, url, descricao, criado_em) VALUES (?, ?, ?, ?, ?)')
            ->execute(array_merge($dados, [crm_agora()]));
    }
    return '';
}

function crm_atalho_excluir(int $id): void
{
    crm_db()->prepare('DELETE FROM atalhos WHERE id = ?')->execute([$id]);
}

/* ---------------------------------------------------------------- resumo */

/* "hoje às 14h30", "amanhã às 9h", "quinta-feira às 10h" ou "dia 08/01 às 15h" */
function crm_quando(string $data): string
{
    $d = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $data);
    if (!$d) {
        return $data;
    }
    $dias = (int) (new DateTimeImmutable('today'))->diff($d->setTime(0, 0))->format('%r%a');
    $hora = $d->format('G') . 'h' . ($d->format('i') !== '00' ? $d->format('i') : '');
    if ($dias === 0) {
        $dia = 'hoje';
    } elseif ($dias === 1) {
        $dia = 'amanhã';
    } elseif ($dias > 1 && $dias < 7) {
        $dia = CRM_DIAS_SEMANA[(int) $d->format('w')];
    } else {
        $dia = 'dia ' . $d->format('d/m');
    }
    return $dia . ' às ' . $hora;
}

function crm_central_resumo(): array
{
    $db = crm_db();
    $agora = crm_agora();
    $abertas = "'" . implode("','", CRM_ETAPAS_ABERTAS) . "'";
    $r = ['etapas' => array_fill_keys(CRM_ETAPAS_ABERTAS, 0)];
    foreach ($db->query("SELECT status, COUNT(*) n FROM leads WHERE status IN ($abertas) GROUP BY status") as $l) {
        $r['etapas'][$l['status']] = (int) $l['n'];
    }

    $st = $db->prepare("SELECT COUNT(*) FROM leads WHERE status IN ($abertas) AND proxima_acao_em IS NOT NULL AND proxima_acao_em < ?");
    $st->execute([$agora]);
    $r['atrasadas'] = (int) $st->fetchColumn();

    /* Próxima reunião (a que começou há menos de 1 h ainda aparece) */
    $st = $db->prepare("SELECT id, nome, empresa, reuniao_em FROM leads WHERE status IN ($abertas) AND reuniao_em >= ? ORDER BY reuniao_em LIMIT 1");
    $st->execute([date('Y-m-d H:i:s', time() - 3600)]);
    $r['reuniao'] = $st->fetch() ?: null;

    /* Últimos 30 dias, contando hoje */
    $inicio = new DateTimeImmutable('today -29 days');
    $r['dias'] = [];
    for ($i = 0; $i < 30; $i++) {
        $r['dias'][$inicio->modify("+$i days")->format('Y-m-d')] = 0;
    }
    $st = $db->prepare('SELECT substr(criado_em, 1, 10) dia, COUNT(*) n FROM leads WHERE criado_em >= ? GROUP BY dia');
    $st->execute([$inicio->format('Y-m-d 00:00:00')]);
    foreach ($st as $l) {
        if (isset($r['dias'][$l['dia']])) {
            $r['dias'][$l['dia']] = (int) $l['n'];
        }
    }
    $r['leads'] = array_sum($r['dias']);
    $st = $db->prepare('SELECT COUNT(*) FROM leads WHERE agendada_em >= ?');
    $st->execute([$inicio->format('Y-m-d 00:00:00')]);
    $r['reunioes'] = (int) $st->fetchColumn();
    $st = $db->prepare("SELECT COUNT(*) n, COALESCE(SUM(valor_mensal), 0) valor FROM leads WHERE status = 'ganho' AND fechado_em >= ?");
    $st->execute([$inicio->format('Y-m-d 00:00:00')]);
    $r['vendas'] = $st->fetch();

    $r['aberta'] = $db->query('SELECT p.ultima_visita, l.id, l.nome, l.empresa FROM propostas p JOIN leads l ON l.id = p.lead_id
        WHERE p.ultima_visita IS NOT NULL ORDER BY p.ultima_visita DESC LIMIT 1')->fetch() ?: null;

    /* Quem já tem proposta ou onboarding, do mais recente para o mais antigo */
    $r['clientes'] = $db->query("SELECT l.id, l.nome, l.empresa, l.status, l.whatsapp,
            p.token AS p_token, p.ativa AS p_ativa, p.visitas AS p_visitas, p.ultima_visita AS p_ultima, p.secao_max, p.atualizado_em AS p_em,
            o.token AS o_token, o.ativa AS o_ativa, o.marcas, o.atualizado_em AS o_em
        FROM leads l LEFT JOIN propostas p ON p.lead_id = l.id LEFT JOIN onboardings o ON o.lead_id = l.id
        WHERE p.id IS NOT NULL OR o.id IS NOT NULL
        ORDER BY MAX(COALESCE(p.ultima_visita, ''), COALESCE(p.atualizado_em, ''), COALESCE(o.atualizado_em, '')) DESC LIMIT 12")->fetchAll();
    $r['total_propostas'] = (int) $db->query('SELECT COUNT(*) FROM propostas')->fetchColumn();
    $r['total_onboardings'] = (int) $db->query('SELECT COUNT(*) FROM onboardings')->fetchColumn();
    return $r;
}

/* Contagem por dia em matriz de pontos: cada ponto é 1 (ou mais, em mês cheio).
   Usada no painel da Central e, pequena, nos indicadores do funil. */
function crm_pontos(array $dias, string $um = 'lead', string $varios = 'leads', int $linhas = 8): string
{
    $por = max(1, (int) ceil(max($dias) / $linhas));
    $passo = 26;
    $larg = count($dias) * $passo;
    $alt = $linhas * 18;
    $hoje = date('Y-m-d');
    $svg = '<svg class="pontos-svg" viewBox="0 0 ' . $larg . ' ' . $alt . '" role="img" aria-label="' . h(ucfirst($varios)) . ' por dia nos últimos 30 dias. Total: ' . array_sum($dias) . '. Maior dia: ' . max($dias) . '.">';
    $c = 0;
    foreach ($dias as $dia => $n) {
        $acesos = (int) ceil($n / $por);
        $x = $c * $passo + 7;
        $rotulo = substr($dia, 8, 2) . '/' . substr($dia, 5, 2) . ': ' . $n . ' ' . ($n === 1 ? $um : $varios);
        $svg .= '<g class="dia' . ($dia === $hoje ? ' hoje' : '') . '"><title>' . h($rotulo) . '</title><rect class="alvo-dia" x="' . ($c * $passo) . '" y="0" width="' . $passo . '" height="' . $alt . '"/>';
        for ($l = 0; $l < $linhas; $l++) {
            $svg .= '<rect class="' . ($l < $acesos ? 'on' : 'off') . '" x="' . $x . '" y="' . ($alt - ($l + 1) * 18 + 4) . '" width="12" height="12" rx="3"/>';
        }
        $svg .= '</g>';
        $c++;
    }
    return $svg . '</svg>' . ($por > 1 && $linhas > 4 ? '<p class="pontos-escala">Cada ponto vale até ' . $por . ' ' . h($varios) . '.</p>' : '');
}
