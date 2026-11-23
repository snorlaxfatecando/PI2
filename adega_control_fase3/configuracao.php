<?php
require_once 'conexao.php';
require_once 'funcoes.php';

if ((int) $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn() > 0) {
    http_response_code(403);
    exit('Configuração inicial concluída. Cadastro bloqueado.');
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $nome = trim($_POST['nome'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $senha = $_POST['senha'] ?? '';
    $conf = $_POST['confirmacao'] ?? '';

    if ($nome === '' || mb_strlen($nome) > 120) {
        $erros[] = 'Informe um nome válido.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
        $erros[] = 'Informe um e-mail válido.';
    }

    if (strlen($senha) < 10) {
        $erros[] = 'A senha deve ter pelo menos 10 caracteres.';
    }

    if ($senha !== $conf) {
        $erros[] = 'As senhas não coincidem.';
    }

    if (!$erros) {
        try {
            $s = $pdo->prepare("INSERT INTO usuarios(nome, email, senha) VALUES(?, ?, ?)");
            $s->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
            mensagem('success', 'Proprietário criado. Faça login.');
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            $erros[] = 'Não foi possível criar o usuário. Verifique o e-mail.';
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Configuração | AdegaControl</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">
    <main class="auth-card">
        <a class="brand auth-brand" href="#">
            <span class="brand-mark">A</span>
            <span>Adega<span class="brand-light">Control</span></span>
        </a>
        <p class="eyebrow">PRIMEIRO ACESSO</p>
        <h1>Criar proprietário</h1>
        <p class="muted">Crie a única conta autorizada. Esta tela será bloqueada após o cadastro.</p>

        <?php if ($erros): ?>
            <div class="alert error">
                <?php foreach ($erros as $e): ?>
                    <div><?= h($e) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">

            <label>
                Nome
                <input name="nome" maxlength="120" required value="<?= h($_POST['nome'] ?? '') ?>">
            </label>

            <label>
                E-mail
                <input type="email" name="email" maxlength="190" required value="<?= h($_POST['email'] ?? '') ?>">
            </label>

            <label>
                Senha (mínimo 10 caracteres)
                <input type="password" name="senha" minlength="10" required>
            </label>

            <label>
                Confirmar senha
                <input type="password" name="confirmacao" minlength="10" required>
            </label>

            <button class="button">Criar acesso do proprietário</button>
        </form>

        <p class="auth-foot">Apenas uma conta poderá ser criada por esta tela.</p>
    </main>
</body>
</html>