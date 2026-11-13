<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/funcoes.php';

$termo = trim($_GET['busca'] ?? '');
$sql = "SELECT id, nome, categoria, safra_ano, preco, quantidade FROM produtos";
$params = [];
if ($termo !== '') {
    $sql .= " WHERE nome LIKE :termo OR categoria LIKE :termo";
    $params[':termo'] = '%' . $termo . '%';
}
$sql .= " ORDER BY nome ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produtos = $stmt->fetchAll();

$totalProdutos = (int)$pdo->query("SELECT COUNT(*) FROM produtos")->fetchColumn();
$totalUnidades = (int)$pdo->query("SELECT COALESCE(SUM(quantidade), 0) FROM produtos")->fetchColumn();
$baixoEstoque = (int)$pdo->query("SELECT COUNT(*) FROM produtos WHERE quantidade <= 5")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estoque | Adega</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-mark">A</span><span>Adega<span class="brand-light">Control</span></span></a>
    <nav><a class="active" href="index.php">Estoque</a><a href="cadastrar.php">Cadastrar produto</a><a href="movimentacao.php">Movimentar estoque</a></nav>
</header>
<main class="container">
    <section class="welcome">
        <div><p class="eyebrow">PAINEL DE CONTROLE</p><h1>Estoque da adega</h1><p class="muted">Acompanhe seus produtos e quantidades em um só lugar.</p></div>
        <a class="button" href="cadastrar.php">＋ Novo produto</a>
    </section>

    <?php exibirMensagem(); ?>

    <section class="stats">
        <article class="stat-card"><span>Produtos cadastrados</span><strong><?= $totalProdutos ?></strong></article>
        <article class="stat-card"><span>Unidades em estoque</span><strong><?= $totalUnidades ?></strong></article>
        <article class="stat-card"><span>Estoque baixo (5 ou menos)</span><strong><?= $baixoEstoque ?></strong></article>
    </section>

    <section class="panel">
        <div class="panel-heading"><div><h2>Produtos</h2><p class="muted">Consulta atualizada diretamente do banco de dados.</p></div>
            <form class="search" method="get"><input type="search" name="busca" placeholder="Buscar produto ou categoria..." value="<?= h($termo) ?>"><button class="button button-small" type="submit">Buscar</button></form>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Produto</th><th>Categoria</th><th>Safra/ano</th><th>Preço</th><th>Quantidade</th><th>Status</th><th>Ação</th></tr></thead>
                <tbody>
                <?php if (!$produtos): ?>
                    <tr><td colspan="7" class="empty">Nenhum produto encontrado. Cadastre o primeiro produto.</td></tr>
                <?php else: foreach ($produtos as $produto): ?>
                    <tr>
                        <td class="product-name"><?= h($produto['nome']) ?></td>
                        <td><?= h($produto['categoria']) ?></td>
                        <td><?= $produto['safra_ano'] ? h($produto['safra_ano']) : '—' ?></td>
                        <td>R$ <?= number_format((float)$produto['preco'], 2, ',', '.') ?></td>
                        <td><?= (int)$produto['quantidade'] ?></td>
                        <td><span class="pill <?= (int)$produto['quantidade'] <= 5 ? 'pill-warning' : 'pill-ok' ?>"><?= (int)$produto['quantidade'] <= 5 ? 'Estoque baixo' : 'Disponível' ?></span></td>
                        <td><a class="text-link" href="movimentacao.php?produto_id=<?= (int)$produto['id'] ?>">Movimentar</a></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <p class="footer-note">AdegaControl · Protótipo funcional — Fase 2</p>
</main>
</body>
</html>
