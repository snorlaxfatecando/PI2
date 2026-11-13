<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/funcoes.php';

$categorias = ['Vinho', 'Cerveja', 'Destilado', 'Espumante', 'Outros'];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $nome = trim($_POST['nome'] ?? '');
    $categoria = $_POST['categoria'] ?? '';
    $safra = trim($_POST['safra_ano'] ?? '');
    $precoTexto = str_replace(',', '.', trim($_POST['preco'] ?? ''));
    $quantidadeTexto = trim($_POST['quantidade'] ?? '');

    if ($nome === '' || mb_strlen($nome) > 150) $erros[] = 'Informe um nome válido (até 150 caracteres).';
    if (!in_array($categoria, $categorias, true)) $erros[] = 'Selecione uma categoria válida.';
    if ($safra !== '' && (!ctype_digit($safra) || (int)$safra < 1900 || (int)$safra > 2100)) $erros[] = 'Informe um ano entre 1900 e 2100 ou deixe em branco.';
    if (!is_numeric($precoTexto) || (float)$precoTexto < 0) $erros[] = 'Informe um preço válido e não negativo.';
    if ($quantidadeTexto === '' || filter_var($quantidadeTexto, FILTER_VALIDATE_INT) === false || (int)$quantidadeTexto < 0) $erros[] = 'A quantidade deve ser um número inteiro igual ou maior que zero.';

    if (!$erros) {
        $stmt = $pdo->prepare("INSERT INTO produtos (nome, categoria, safra_ano, preco, quantidade) VALUES (:nome, :categoria, :safra, :preco, :quantidade)");
        $stmt->execute([
            ':nome' => $nome,
            ':categoria' => $categoria,
            ':safra' => $safra === '' ? null : (int)$safra,
            ':preco' => $precoTexto,
            ':quantidade' => (int)$quantidadeTexto,
        ]);
        redirecionarComMensagem('success', 'Produto cadastrado com sucesso!');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Cadastrar produto | Adega</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">A</span><span>Adega<span class="brand-light">Control</span></span></a><nav><a href="index.php">Estoque</a><a class="active" href="cadastrar.php">Cadastrar produto</a><a href="movimentacao.php">Movimentar estoque</a></nav></header>
<main class="container narrow">
    <section class="welcome"><div><p class="eyebrow">CATÁLOGO</p><h1>Novo produto</h1><p class="muted">Adicione uma bebida ao estoque.</p></div><a class="button button-secondary" href="index.php">← Voltar</a></section>
    <section class="panel form-panel">
        <?php if ($erros): ?><div class="alert error"><?php foreach ($erros as $erro) echo '<div>' . h($erro) . '</div>'; ?></div><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
            <label>Nome do produto<input type="text" name="nome" maxlength="150" required value="<?= h($_POST['nome'] ?? '') ?>" placeholder="Ex.: Vinho Tinto Reserva"></label>
            <div class="form-grid">
                <label>Categoria<select name="categoria" required><option value="">Selecione...</option><?php foreach ($categorias as $cat): ?><option value="<?= h($cat) ?>" <?= ($_POST['categoria'] ?? '') === $cat ? 'selected' : '' ?>><?= h($cat) ?></option><?php endforeach; ?></select></label>
                <label>Safra / ano <span class="optional">(opcional)</span><input type="number" name="safra_ano" min="1900" max="2100" value="<?= h($_POST['safra_ano'] ?? '') ?>" placeholder="Ex.: 2022"></label>
                <label>Preço (R$)<input type="number" name="preco" min="0" step="0.01" required value="<?= h($_POST['preco'] ?? '') ?>" placeholder="0,00"></label>
                <label>Quantidade inicial<input type="number" name="quantidade" min="0" step="1" required value="<?= h($_POST['quantidade'] ?? '0') ?>"></label>
            </div>
            <button class="button" type="submit">Salvar produto</button>
        </form>
    </section>
</main>
</body>
</html>
