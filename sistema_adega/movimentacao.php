<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/funcoes.php';

$produtos = $pdo->query("SELECT id, nome, quantidade FROM produtos ORDER BY nome")->fetchAll();
$produtoSelecionado = (int)($_GET['produto_id'] ?? $_POST['produto_id'] ?? 0);
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $tipo = $_POST['tipo'] ?? '';
    $quantidade = filter_var($_POST['quantidade'] ?? null, FILTER_VALIDATE_INT);
    $observacao = trim($_POST['observacao'] ?? '');

    if ($produtoSelecionado < 1) $erros[] = 'Selecione um produto.';
    if (!in_array($tipo, ['entrada', 'saida'], true)) $erros[] = 'Selecione entrada ou saída.';
    if ($quantidade === false || $quantidade < 1) $erros[] = 'A quantidade deve ser um inteiro maior que zero.';
    if (mb_strlen($observacao) > 255) $erros[] = 'A observação deve ter no máximo 255 caracteres.';

    if (!$erros) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("SELECT quantidade FROM produtos WHERE id = :id FOR UPDATE");
            $stmt->execute([':id' => $produtoSelecionado]);
            $produto = $stmt->fetch();

            if (!$produto) {
                throw new RuntimeException('Produto não encontrado.');
            }
            $saldo = (int)$produto['quantidade'];
            if ($tipo === 'saida' && $quantidade > $saldo) {
                throw new RuntimeException('Estoque insuficiente. Saldo atual: ' . $saldo . ' unidade(s).');
            }

            $novoSaldo = $tipo === 'entrada' ? $saldo + $quantidade : $saldo - $quantidade;
            $update = $pdo->prepare("UPDATE produtos SET quantidade = :quantidade WHERE id = :id");
            $update->execute([':quantidade' => $novoSaldo, ':id' => $produtoSelecionado]);

            $insert = $pdo->prepare("INSERT INTO movimentacoes (produto_id, tipo, quantidade, observacao) VALUES (:produto_id, :tipo, :quantidade, :observacao)");
            $insert->execute([
                ':produto_id' => $produtoSelecionado,
                ':tipo' => $tipo,
                ':quantidade' => $quantidade,
                ':observacao' => $observacao !== '' ? $observacao : null,
            ]);
            $pdo->commit();

            redirecionarComMensagem('success', 'Movimentação registrada. Novo saldo: ' . $novoSaldo . ' unidade(s).');
            header('Location: index.php');
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $erros[] = $e instanceof RuntimeException ? $e->getMessage() : 'Não foi possível registrar a movimentação.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Movimentação | Adega</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">A</span><span>Adega<span class="brand-light">Control</span></span></a><nav><a href="index.php">Estoque</a><a href="cadastrar.php">Cadastrar produto</a><a class="active" href="movimentacao.php">Movimentar estoque</a></nav></header>
<main class="container narrow">
    <section class="welcome"><div><p class="eyebrow">CONTROLE DE OPERAÇÕES</p><h1>Movimentar estoque</h1><p class="muted">Registre entradas e saídas sem permitir saldo negativo.</p></div><a class="button button-secondary" href="index.php">← Voltar</a></section>
    <section class="panel form-panel">
        <?php if ($erros): ?><div class="alert error"><?php foreach ($erros as $erro) echo '<div>' . h($erro) . '</div>'; ?></div><?php endif; ?>
        <?php if (!$produtos): ?><p class="empty">Cadastre um produto antes de registrar movimentações.</p><a class="button" href="cadastrar.php">Cadastrar produto</a>
        <?php else: ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
            <label>Produto<select name="produto_id" required><option value="">Selecione...</option><?php foreach ($produtos as $p): ?><option value="<?= (int)$p['id'] ?>" <?= $produtoSelecionado === (int)$p['id'] ? 'selected' : '' ?>><?= h($p['nome']) ?> — saldo: <?= (int)$p['quantidade'] ?></option><?php endforeach; ?></select></label>
            <div class="form-grid">
                <label>Tipo de movimentação<select name="tipo" required><option value="">Selecione...</option><option value="entrada" <?= ($_POST['tipo'] ?? '') === 'entrada' ? 'selected' : '' ?>>Entrada</option><option value="saida" <?= ($_POST['tipo'] ?? '') === 'saida' ? 'selected' : '' ?>>Saída</option></select></label>
                <label>Quantidade<input type="number" name="quantidade" min="1" step="1" required value="<?= h($_POST['quantidade'] ?? '') ?>"></label>
            </div>
            <label>Observação <span class="optional">(opcional)</span><input type="text" name="observacao" maxlength="255" value="<?= h($_POST['observacao'] ?? '') ?>" placeholder="Ex.: compra do fornecedor"></label>
            <button class="button" type="submit">Registrar movimentação</button>
        </form>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
