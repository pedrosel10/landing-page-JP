<?php
/* Prévia do modelo de onboarding com um cliente de exemplo (só para quem está logado). */

require __DIR__ . '/../inc/crm.php';
$usuario = crm_usuario_logado();
if (!$usuario) {
    header('Location: login.php');
    exit;
}

crm_onboarding_mostrar([
    'exemplo'          => true,
    'nome'             => 'Marina',
    'empresa'          => 'Clínica Aurora',
    'data'             => crm_data_extenso(null),
    'prazo_acessos'    => '48 horas',
    'data_diagnostico' => '',
    'email_acessos'    => crm_config('onboarding_email'),
    'meta_bm_id'       => crm_config('onboarding_meta_bm'),
    'pessoas'          => ['decisor' => 'Marina', 'ponto_focal' => '', 'aprova_criativos' => '', 'atende_leads' => '', 'financeiro' => ''],
    'numeros'          => (object) [],
    'servidor'         => null,
], 'Modelo de onboarding · J.P.Growth');
