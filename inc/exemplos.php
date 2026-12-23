<?php
/* Leads de exemplo: preenchem o CRM para apresentar, treinar ou testar.
   Entram e saem pela página Conta. Ficam marcados na coluna "exemplo", ganham um selo
   no painel e nunca vão para a Meta, para o Google Ads nem para o CSV exportado.
   Nomes e empresas são inventados; os e-mails usam ".example", domínio reservado que não
   existe, e os telefones começam com 90000, faixa que não é de ninguém.
   ATENÇÃO: o servidor roda PHP 7.4 (não use funções exclusivas do PHP 8). */

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(404);
    exit;
}

/* Etapa: há quantos dias chegou e há quantos dias está na etapa (0.02 = meia hora).
   'acao' = [próxima ação, em quantos dias] (negativo = atrasada). 'sql' = critérios confirmados. */
function crm_exemplos_lista(): array
{
    $tudo = ['qual_orcamento', 'qual_decisor', 'qual_verba', 'qual_operacao', 'qual_dor', 'qual_momento'];
    $quase = ['qual_orcamento', 'qual_decisor', 'qual_verba', 'qual_operacao', 'qual_dor'];
    $l = function ($nome, $empresa, $segmento, $etapa, $chegou, $naEtapa, $fat, $inv, $atd, $enc, $cargo, $desafio, $fonte, $objetivo, array $extra = []) {
        return compact('nome', 'empresa', 'segmento', 'etapa', 'chegou', 'naEtapa', 'fat', 'inv', 'atd', 'enc', 'cargo', 'desafio', 'fonte', 'objetivo', 'extra');
    };
    return [
        /* Novo contato */
        $l('Marina Duarte', 'Clínica Vila Aurora', 'Clínica / saúde', 'novo', 0.02, 0.02, '200-500k', '5-10k', 'equipe', 'agora', 'socio', 'leads-nao-convertem', 'instagram', 'Recebemos bastante contato no WhatsApp, mas poucos viram consulta marcada.'),
        $l('Rafael Prates', 'Prates Planejados', 'Loja / varejo', 'novo', 0.12, 0.12, '100-200k', '2-5k', 'dono', 'agora', 'socio', 'resultado-oscila', 'google', 'Tem mês que vendo dez projetos e tem mês que vendo dois. Quero constância.'),
        $l('Bianca Toledo', 'Studio Toledo', 'Estética e beleza', 'novo', 0.8, 0.8, '50-100k', 'parou', 'dono', 'depois', 'socio', 'poucos-leads', 'instagram', 'Quero encher a agenda da semana, que hoje depende de indicação.'),
        /* Em atendimento */
        $l('Caio Bastos', 'Bastos Engenharia', 'Empresa de serviços', 'atendimento', 2, 1.8, '500k-1mi', '10-20k', 'processo', 'agora', 'socio', 'cac-alto', 'google', 'O custo por contrato dobrou neste ano e não entendo o motivo.', ['acao' => ['Ligar para marcar a reunião', 0.2], 'sql' => $quase, 'nota' => 'Atendeu na primeira ligação. Já trabalha com agência e está insatisfeito com os relatórios.']),
        $l('Lívia Moura', 'Escola Horizonte Azul', 'Educação', 'atendimento', 4, 3.7, '200-500k', '5-10k', 'equipe', 'agora', 'diretor', 'poucos-leads', 'instagram', 'Precisamos de matrículas para o próximo semestre.', ['acao' => ['Enviar mensagem com horários', -0.6], 'nota' => 'Pediu para falar depois das 14h. A decisão passa pelo sócio.']),
        $l('Henrique Sales', 'Sales Climatização', 'Empresa de serviços', 'atendimento', 1.6, 1.4, '100-200k', '2-5k', 'equipe', 'agora', 'socio', 'sem-clareza', 'google', 'Não sei qual anúncio traz os clientes que fecham.', ['acao' => ['Confirmar verba mensal', 1.1]]),
        $l('Paula Nogueira', 'Nogueira Doces', 'Restaurante / alimentação', 'atendimento', 5, 4.6, '50-100k', '2-5k', 'dono', 'depois', 'socio', 'lucro-incerto', 'instagram', 'Vendo bem, mas não sei se o anúncio dá lucro.', ['nota' => 'Interessada, mas quer começar depois da reforma da loja.']),
        /* Reunião agendada */
        $l('Otávio Lemos', 'Lemos Pet Center', 'Loja / varejo', 'agendada', 6, 3, '200-500k', '5-10k', 'equipe', 'agora', 'socio', 'resultado-oscila', 'instagram', 'Quero abrir a segunda loja com previsibilidade.', ['reuniao' => 1, 'hora' => '14:30', 'acao' => ['Confirmar a reunião', 0.3], 'sql' => $quase, 'nota' => 'Vai trazer os números dos últimos três meses para a reunião.']),
        $l('Helena Reis', 'Reis Odontologia', 'Odontologia', 'agendada', 5, 2, '500k-1mi', '10-20k', 'processo', 'agora', 'socio', 'leads-nao-convertem', 'google', 'Chegam muitos contatos sem perfil para implante.', ['reuniao' => 2, 'hora' => '10:00', 'acao' => ['Enviar convite com o link', 0.9], 'sql' => $tudo]),
        $l('Thiago Amaral', 'Amaral Imóveis', 'Imobiliária', 'agendada', 8, 4, '1-5mi', '20-50k', 'processo', 'agora', 'diretor', 'cac-alto', 'google', 'Temos corretores bons e poucos contatos qualificados.', ['reuniao' => 4, 'hora' => '16:00', 'acao' => ['Pedir acesso de leitura às contas', -0.4], 'nota' => 'Dois sócios vão participar da chamada.']),
        /* Reunião realizada */
        $l('Bruno Teles', 'Teles Energia Solar', 'Empresa de serviços', 'realizada', 10, 1.2, '500k-1mi', '20-50k', 'equipe', 'agora', 'socio', 'agencia-sem-resultado', 'google', 'A agência atual só mostra curtidas. Quero ver venda.', ['acao' => ['Enviar a proposta', 0.4], 'sql' => $tudo, 'nota' => 'Reunião muito boa. Dor clara: não acompanha qual contato vira contrato. Quer começar no próximo mês.']),
        $l('Camila Freitas', 'Freitas Pilates', 'Clínica / saúde', 'realizada', 12, 2.1, '100-200k', '2-5k', 'equipe', 'agora', 'socio', 'poucos-leads', 'instagram', 'Quero lotar as turmas da manhã.', ['acao' => ['Montar a proposta', 1.2], 'sql' => $quase]),
        /* Proposta enviada */
        $l('Nina Falcão', 'Ateliê Falcão', 'E-commerce', 'proposta', 14, 5, '200-500k', '10-20k', 'equipe', 'agora', 'socio', 'cac-alto', 'instagram', 'O frete e o anúncio estão comendo a margem.', ['acao' => ['Cobrar resposta da proposta', -0.8], 'sql' => $tudo, 'visitas' => [4, 12, 520, 0.7], 'nota' => 'Gostou do plano. Vai conversar com a sócia antes de responder.']),
        $l('Davi Rocha', 'Rocha Odonto', 'Odontologia', 'proposta', 11, 2, '200-500k', '5-10k', 'processo', 'agora', 'socio', 'leads-nao-convertem', 'google', 'Quero saber por que o contato marca e não aparece.', ['acao' => ['Tirar dúvidas do contrato', 0.8], 'sql' => $quase, 'visitas' => [2, 17, 810, 0.2]]),
        $l('Elisa Porto', 'Porto Cursos', 'Educação', 'proposta', 16, 8, '100-200k', '5-10k', 'equipe', 'agora', 'diretor', 'resultado-oscila', 'instagram', 'Precisamos vender as turmas o ano todo, não só em janeiro.', ['acao' => ['Ligar para saber se viu', 1.4], 'sql' => $quase]),
        /* Venda realizada */
        $l('Tânia Luz', 'Luz Estética Avançada', 'Estética e beleza', 'ganho', 24, 9, '200-500k', '5-10k', 'equipe', 'agora', 'socio', 'leads-nao-convertem', 'instagram', 'Quero que a recepção consiga acompanhar todos os contatos.', ['valor' => 4000, 'sql' => $tudo, 'visitas' => [5, 18, 940, 10], 'onboarding' => 1, 'nota' => 'Fechou depois da segunda conversa. Quer foco em harmonização.']),
        $l('Igor Matos', 'Matos Imóveis', 'Imobiliária', 'ganho', 21, 5, '500k-1mi', '10-20k', 'processo', 'agora', 'socio', 'cac-alto', 'google', 'Quero crescer sem aumentar tanto a verba.', ['valor' => 5000, 'sql' => $tudo, 'visitas' => [3, 18, 660, 6], 'onboarding' => 2]),
        $l('Renata Vidal', 'Vidal Arquitetura', 'Empresa de serviços', 'ganho', 28, 14, '200-500k', '5-10k', 'equipe', 'agora', 'socio', 'sem-clareza', 'google', 'Quero receber pedidos de projeto maiores.', ['valor' => 4500, 'sql' => $tudo, 'visitas' => [2, 15, 430, 15]]),
        /* Perdido */
        $l('Fábio Nery', 'Nery Auto Center', 'Loja / varejo', 'perdido', 18, 9, '200-500k', '5-10k', 'equipe', 'agora', 'socio', 'agencia-sem-resultado', 'google', 'Quero trocar de agência ainda este mês.', ['motivo' => 'concorrente', 'sql' => $quase, 'nota' => 'Fechou com uma empresa da cidade. Retomar contato em seis meses.']),
        $l('Joana Pires', 'Pires Confeitaria', 'Restaurante / alimentação', 'perdido', 9, 8, 'ate-50k', 'nunca', 'dono', 'nao-cabe', 'socio', 'estruturar-marketing', 'instagram', 'Estou começando agora e queria divulgar.', ['motivo' => 'sem-orcamento']),
        $l('Marcos Leal', 'Leal Reformas', 'Empresa de serviços', 'perdido', 15, 11, '50-100k', 'ate-2k', 'dono', 'depois', 'socio', 'poucos-leads', 'instagram', 'Preciso de mais obras.', ['motivo' => 'nao-respondeu']),
        $l('Sara Vidigal', 'Vidigal Moda', 'E-commerce', 'perdido', 26, 19, '100-200k', '2-5k', 'equipe', 'depois', 'marketing', 'lucro-incerto', 'instagram', 'Queremos vender mais pelo site.', ['motivo' => 'momento']),
        $l('Gustavo Paiva', 'Paiva Suplementos', 'Loja / varejo', 'perdido', 20, 13, '100-200k', '5-10k', 'dono', 'agora', 'socio', 'resultado-oscila', 'google', 'Vendo no balcão e quero vender pela internet.', ['motivo' => 'nao-compareceu', 'faltou' => true]),
        $l('Alice Brandão', 'Brandão Terapias', 'Clínica / saúde', 'perdido', 13, 12, 'ate-50k', 'ate-2k', 'ninguem', 'nao-cabe', 'socio', 'poucos-leads', 'instagram', 'Quero atrair os primeiros pacientes.', ['motivo' => 'sem-perfil']),
    ];
}

function crm_exemplos_total(): int
{
    return (int) crm_db()->query('SELECT COUNT(*) FROM leads WHERE exemplo = 1')->fetchColumn();
}

/* Adiciona os exemplos (só se ainda não houver nenhum). Devolve quantos entraram. */
function crm_exemplos_adicionar(string $autor): int
{
    $db = crm_db();
    /* IMMEDIATE: dois cliques seguidos não duplicam a lista */
    $db->exec('BEGIN IMMEDIATE');
    try {
        if (crm_exemplos_total() > 0) {
            $db->exec('ROLLBACK');
            return 0;
        }
        $total = 0;
        foreach (crm_exemplos_lista() as $i => $e) {
            crm_exemplo_gravar($e, $i, $autor);
            $total++;
        }
        $db->exec('COMMIT');
        return $total;
    } catch (Throwable $erro) {
        $db->exec('ROLLBACK');
        throw $erro;
    }
}

/* Remove só o que está marcado como exemplo. Notas, propostas e onboardings deles saem junto. */
function crm_exemplos_remover(): int
{
    $st = crm_db()->prepare('DELETE FROM leads WHERE exemplo = 1');
    $st->execute();
    return $st->rowCount();
}

function crm_exemplo_gravar(array $e, int $i, string $autor): void
{
    $db = crm_db();
    $x = $e['extra'];
    $quando = function (float $dias): string {
        return date('Y-m-d H:i:s', time() - (int) round($dias * 86400));
    };
    /* Horário comercial para as datas antigas; as de hoje ficam relativas à hora do clique */
    $em = $e['chegou'] < 1 ? $quando($e['chegou']) : substr($quando($e['chegou']), 0, 11) . sprintf('%02d:%02d:00', 9 + ($i * 5) % 9, ($i * 17) % 60);
    $etapaEm = max($em, $quando($e['naEtapa']));
    $contato = null;
    if ($e['etapa'] !== 'novo') {
        $contato = min(date('Y-m-d H:i:s', strtotime($em) + [240, 420, 780, 1500, 3000][$i % 5]), $etapaEm);
    }
    $site = trim((string) preg_replace('/[^a-z0-9]+/', '', strtolower(strtr($e['empresa'], [
        'á' => 'a', 'ã' => 'a', 'â' => 'a', 'é' => 'e', 'ê' => 'e', 'í' => 'i', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ú' => 'u', 'ç' => 'c', 'Á' => 'a', 'É' => 'e',
    ])))) . '.example';

    $lead = [
        'exemplo' => 1, 'criado_em' => $em, 'atualizado_em' => $etapaEm, 'etapa_desde' => $etapaEm,
        'nome' => $e['nome'], 'whatsapp' => sprintf('(27) 90000-00%02d', $i + 1), 'email' => 'contato@' . $site,
        'empresa' => $e['empresa'], 'site_instagram' => $i % 4 === 3 ? '' : $site, 'segmento' => $e['segmento'],
        'faturamento' => $e['fat'], 'investimento' => $e['inv'], 'atendimento' => $e['atd'], 'encaixe' => $e['enc'],
        'cargo' => $e['cargo'], 'desafio' => $e['desafio'], 'objetivo' => $e['objetivo'], 'status' => $e['etapa'],
        'utm_source' => $e['fonte'], 'visto_em' => $contato, 'primeiro_contato_em' => $contato,
        'qual_decisor' => $e['cargo'] === 'socio' ? 1 : 0,
    ];
    foreach ($x['sql'] ?? [] as $criterio) {
        $lead[$criterio] = 1;
    }
    if (isset($x['acao'])) {
        $lead['proxima_acao'] = $x['acao'][0];
        /* Atrasada = ontem; as outras, de amanhã em diante, sempre em horário comercial */
        $dias = $x['acao'][1] < 0 ? -1 : (int) max(1, ceil($x['acao'][1]));
        $lead['proxima_acao_em'] = date('Y-m-d', strtotime($dias . ' days')) . sprintf(' %02d:%s:00', 9 + ($i * 2) % 9, $i % 2 ? '30' : '00');
    }
    if (isset($x['reuniao'])) {
        $lead['reuniao_em'] = substr($quando(-$x['reuniao']), 0, 11) . $x['hora'] . ':00';
    }
    if (in_array($e['etapa'], ['agendada', 'realizada', 'proposta', 'ganho'], true) || !empty($x['faltou'])) {
        $lead['agendada_em'] = $e['etapa'] === 'agendada' ? $etapaEm : $quando(($e['chegou'] + $e['naEtapa']) / 2);
    }
    if ($e['etapa'] === 'ganho' || $e['etapa'] === 'perdido') {
        $lead['fechado_em'] = $etapaEm;
        $lead['valor_mensal'] = $x['valor'] ?? null;
        $lead['motivo_perda'] = $x['motivo'] ?? '';
    }
    $pontos = crm_pontuar($lead);
    $lead['pontuacao'] = $pontos['total'];
    $lead['classe'] = $pontos['classe'];
    $lead['perfil'] = $pontos['nivel'] === 'mql' ? 'compativel' : 'abaixo_do_perfil';
    $lead['qualificacao'] = crm_calcular_qualificacao($lead);
    $lead['mql_em'] = in_array($lead['qualificacao'], ['mql', 'sql'], true) ? $em : null;
    $lead['sql_em'] = $lead['qualificacao'] === 'sql' ? $contato : null;

    $colunas = array_keys($lead);
    $db->prepare('INSERT INTO leads (' . implode(', ', $colunas) . ') VALUES (' . implode(', ', array_fill(0, count($colunas), '?')) . ')')
        ->execute(array_values($lead));
    $id = (int) $db->lastInsertId();

    $nota = $db->prepare('INSERT INTO notas (lead_id, criado_em, autor, texto) VALUES (?, ?, ?, ?)');
    if (isset($x['nota'])) {
        $nota->execute([$id, $etapaEm, $autor, $x['nota']]);
    }
    $proposta = null;
    if ($e['etapa'] === 'proposta' || $e['etapa'] === 'ganho') {
        $enviada = $e['etapa'] === 'proposta' ? $etapaEm : $quando($e['naEtapa'] + 3);
        crm_proposta_salvar($id, crm_proposta_campos(['assessoria' => (string) ($x['valor'] ?? 4000)] + crm_proposta_sugestao($lead)), $autor);
        $v = $x['visitas'] ?? [0, 0, 0, null];
        $db->prepare('UPDATE propostas SET criado_em = ?, atualizado_em = ?, visitas = ?, secao_max = ?, tempo_total = ?, primeira_visita = ?, ultima_visita = ? WHERE lead_id = ?')
            ->execute([$enviada, $enviada, $v[0], max(0, $v[1] - 1), $v[2], $v[3] === null ? null : $enviada, $v[3] === null ? null : max($enviada, $quando($v[3])), $id]);
        $proposta = crm_proposta_do_lead($id);
    }
    if (isset($x['onboarding'])) {
        crm_onboarding_salvar($id, crm_onboarding_campos(crm_onboarding_sugestao($lead, $proposta)), $autor);
        $marcas = $x['onboarding'] === 1
            ? ['ac' => ['meta_ads' => true, 'meta_pagina' => true, 'ga4' => true, 'drive' => true, 'whatsapp' => true], 'cad' => ['empresa' => [0, 1, 2, 3, 4]], 'numeros' => ['meta' => 300000]]
            : ['ac' => ['google_ads' => true, 'whatsapp' => true], 'cad' => ['empresa' => [0, 1]], 'numeros' => []];
        $db->prepare('UPDATE onboardings SET criado_em = ?, atualizado_em = ?, marcas = ? WHERE lead_id = ?')
            ->execute([$etapaEm, $etapaEm, json_encode($marcas), $id]);
    }
    /* As notas automáticas acima saem com a data de agora: acompanham a data do exemplo */
    $db->prepare('UPDATE notas SET criado_em = ? WHERE lead_id = ? AND criado_em > ?')->execute([$etapaEm, $id, $etapaEm]);
}
