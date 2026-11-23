<?php
require_once 'conexao.php';
require_once 'funcoes.php';

if ((int) $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn() === 0) {
    header('Location: configuracao.php');
    exit;
}

if (!empty($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $senha = $_POST['senha'] ?? '';

    $s = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ? LIMIT 1");
    $s->execute([$email]);
    $u = $s->fetch();

    if ($u && password_verify($senha, $u['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $u['id'];
        $_SESSION['usuario_nome'] = $u['nome'];
        header('Location: index.php');
        exit;
    }

    $erro = 'E-mail ou senha inválidos.';
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | AdegaControl</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">
    <main class="auth-card">
        <a class="brand auth-brand" href="#">
            <span class="brand-mark">A</span>
            <span>Adega<span class="brand-light">Control</span></span>
        </a>
        <p class="eyebrow">ACESSO RESTRITO</p>
        <h1>Bem-vindo de volta</h1>
        <p class="muted">Entre com a conta do proprietário.</p>

        <?php mostrarMensagem(); ?>

        <?php if ($erro): ?>
            <div class="alert error"><?= h($erro) ?></div>
        <?php endif; ?>

        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">

            <label>
                E-mail
                <input type="email" name="email" required autocomplete="username">
            </label>

            <label>
                Senha
                <input type="password" name="senha" required autocomplete="current-password">
            </label>

            <button class="button">Entrar no sistema</button>
        </form>

        <p class="auth-foot">Sistema privado — acesso exclusivo do proprietário.</p>
    </main>
</body>
</html>