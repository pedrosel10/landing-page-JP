<?php
/* Troca de senha (encerra todas as outras sessões abertas) e aparência do painel neste aparelho. */

require __DIR__ . '/../inc/crm.php';
require __DIR__ . '/../inc/exemplos.php';
$usuario = crm_exigir_login();
$db = crm_db();
$erro = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    crm_verificar_post();

    /* Aparência: só troca o cookie. Não passa pela senha nem conta como tentativa de login */
    if (($_POST['acao'] ?? '') === 'tema') {
        crm_tema_gravar(($_POST['tema'] ?? '') === 'claro' ? 'claro' : 'escuro');
        header('Location: conta.php#aparencia');
        exit;
    }

    /* Leads de exemplo: entram e saem todos juntos, sem tocar nos leads reais */
    if (($_POST['acao'] ?? '') === 'exemplos') {
        if (($_POST['fazer'] ?? '') === 'remover') {
            $n = crm_exemplos_remover();
            crm_aviso($n ? $n . ' leads de exemplo removidos.' : 'Não havia leads de exemplo.');
        } else {
            $n = crm_exemplos_adicionar($usuario['usuario']);
            crm_aviso($n ? $n . ' leads de exemplo adicionados.' : 'Os leads de exemplo já estão no CRM.');
        }
        header('Location: conta.php');
        exit;
    }

    $atual = (string) ($_POST['atual'] ?? '');
    $nova = (string) ($_POST['nova'] ?? '');
    $confirmar = (string) ($_POST['confirmar'] ?? '');
    crm_atraso_login();

    $st = $db->prepare('SELECT * FROM usuarios WHERE id = ?');
    $st->execute([$usuario['id']]);
    $conta = $st->fetch();

    if (crm_contar_tentativas('login', crm_chave_ip(), CRM_LOGIN_JANELA) >= CRM_LOGIN_MAX_FALHAS) {
        $erro = 'Muitas tentativas. Aguarde 15 minutos e tente de novo.';
    } elseif (!$conta || !password_verify($atual, $conta['senha_hash'])) {
        crm_registrar_tentativa('login', crm_chave_ip());
        $erro = 'A senha atual está incorreta.';
    } elseif (mb_strlen($nova) < 8 || mb_strlen($nova) > 200) {
        $erro = 'A nova senha precisa ter pelo menos 8 caracteres.';
    } elseif (!hash_equals($nova, $confirmar)) {
        $erro = 'A confirmação não confere com a nova senha.';
    } elseif (hash_equals($atual, $nova)) {
        $erro = 'A nova senha precisa ser diferente da atual.';
    } else {
        $db->prepare('UPDATE usuarios SET senha_hash = ?, senha_fraca = ?, versao_sessao = versao_sessao + 1 WHERE id = ?')
            ->execute([password_hash($nova, PASSWORD_DEFAULT), crm_senha_fraca($nova) ? 1 : 0, $conta['id']]);
        $st = $db->prepare('SELECT * FROM usuarios WHERE id = ?');
        $st->execute([$conta['id']]);
        crm_entrar($st->fetch());
        crm_aviso(crm_senha_fraca($nova)
            ? 'Senha trocada. Ela ainda é simples: o ideal é ter 10+ caracteres misturando letras, números e símbolos.'
            : 'Senha trocada com sucesso.');
        header('Location: conta.php');
        exit;
    }
}

crm_topo('Conta', $usuario);
?>
<main class="wrap estreito">
  <a class="voltar" href="index.php">← Central</a>
  <h1>Conta</h1>
  <p class="muted">Usuário: <b><?= h($usuario['usuario']) ?></b></p>

  <section class="cartao">
    <h2>Trocar senha</h2>
    <?php if ($erro): ?><div class="alerta alerta-erro" role="alert"><?= h($erro) ?></div><?php endif; ?>
    <form method="post" class="form">
      <?= crm_csrf_campo() ?>
      <input type="text" name="usuario" value="<?= h($usuario['usuario']) ?>" autocomplete="username" class="oculto" tabindex="-1" aria-hidden="true">
      <label>Senha atual<input type="password" name="atual" required autocomplete="current-password" maxlength="200"></label>
      <label>Nova senha<input type="password" name="nova" required minlength="8" autocomplete="new-password" maxlength="200"></label>
      <label>Confirmar nova senha<input type="password" name="confirmar" required minlength="8" autocomplete="new-password" maxlength="200"></label>
      <p class="muted">Use 10 ou mais caracteres misturando letras maiúsculas, minúsculas, números e símbolos. Ao trocar, outras sessões abertas são encerradas.</p>
      <button type="submit" class="btn btn-primario">Salvar nova senha</button>
    </form>
  </section>

  <form method="post" action="conta.php" class="aparencia" id="aparencia">
    <?= crm_csrf_campo() ?>
    <input type="hidden" name="acao" value="tema">
    <h2>Aparência</h2>
    <p class="muted">A escolha vale só neste aparelho.</p>
    <div class="temas" role="group" aria-label="Aparência do painel">
      <?php foreach (['escuro' => ['Escuro', 'Padrão'], 'claro' => ['Claro', '']] as $tema => $t): ?>
      <button type="submit" name="tema" value="<?= h($tema) ?>" class="tema tema-<?= h($tema) ?>" aria-pressed="<?= crm_tema() === $tema ? 'true' : 'false' ?>">
        <span class="tema-mini" aria-hidden="true"><i></i><i></i><i></i></span>
        <span class="tema-nome"><?= h($t[0]) ?><?php if ($t[1] !== ''): ?> <small><?= h($t[1]) ?></small><?php endif; ?></span>
      </button>
      <?php endforeach; ?>
    </div>
  </form>

  <?php $exemplos = crm_exemplos_total(); ?>
  <form method="post" action="conta.php" class="aparencia exemplos" id="exemplos">
    <?= crm_csrf_campo() ?>
    <input type="hidden" name="acao" value="exemplos">
    <h2>Leads de exemplo</h2>
    <?php if ($exemplos): ?>
    <p class="muted">Há <?= $exemplos ?> no CRM, com o selo "Exemplo". Eles entram nos números do painel. Remover apaga também o que você anotou neles e não mexe nos leads reais.</p>
    <button type="submit" name="fazer" value="remover" class="btn btn-claro">Remover exemplos</button>
    <?php else: ?>
    <p class="muted">Preenchem o CRM com contatos fictícios em todas as etapas. Contam nos números do painel até serem removidos, mas não vão para a Meta, para o Google nem para o CSV.</p>
    <button type="submit" name="fazer" value="adicionar" class="btn btn-claro">Adicionar <?= count(crm_exemplos_lista()) ?> exemplos</button>
    <?php endif; ?>
  </form>
</main>
<?php crm_rodape();
