<?php
$termo = trim($_GET['busca'] ?? '');
$sql = "SELECT id, nome, categoria, safra_ano, preco, quantidade FROM produtos WHERE tipo = :tipo";
$params = [':tipo' => $tipoProduto];

if ($termo !== '') {
    $sql .= " AND (nome LIKE :busca OR categoria LIKE :busca)";
    $params[':busca'] = '%' . $termo . '%';
}

$sql .= " ORDER BY nome";
$s = $pdo->prepare($sql);
$s->execute($params);
$produtos = $s->fetchAll();
?>
<section class="welcome">
    <div>
        <p class="eyebrow"><?= $tipoProduto === 'bebida' ? 'CATÁLOGO DE BEBIDAS' : 'CATÁLOGO DE ALIMENTOS' ?></p>
        <h1><?= h($tituloLista) ?></h1>
        <p class="muted">Consulte preços e quantidades disponíveis.</p>
    </div>
    <a class="button" href="produto_novo.php?tipo=<?= $tipoProduto ?>">＋ Novo <?= $tipoProduto === 'bebida' ? 'bebida' : 'alimento' ?></a>
</section>

<?php mostrarMensagem(); ?>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Produtos cadastrados</h2>
            <p class="muted"><?= count($produtos) ?> item(ns) nesta categoria.</p>
        </div>
        <form class="search">
            <input type="search" name="busca" placeholder="Buscar nome ou categoria..." value="<?= h($termo) ?>">
            <button class="button button-small">Buscar</button>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <?php if ($tipoProduto === 'bebida'): ?>
                        <th>Safra/ano</th>
                    <?php endif; ?>
                    <th>Preço</th>
                    <th>Quantidade</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$produtos): ?>
                    <tr>
                        <td colspan="<?= $tipoProduto === 'bebida' ? 7 : 6 ?>" class="empty">Nenhum item cadastrado nesta categoria.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($produtos as $p): ?>
                        <tr>
                            <td class="product-name"><?= h($p['nome']) ?></td>
                            <td><?= h($p['categoria']) ?></td>
                            <?php if ($tipoProduto === 'bebida'): ?>
                                <td><?= $p['safra_ano'] ? h($p['safra_ano']) : '—' ?></td>
                            <?php endif; ?>
                            <td><?= dinheiro($p['preco']) ?></td>
                            <td><?= $p['quantidade'] ?></td>
                            <td>
                                <span class="pill <?= $p['quantidade'] <= 5 ? 'pill-warning' : 'pill-ok' ?>">
                                    <?= $p['quantidade'] <= 5 ? 'Estoque baixo' : 'Disponível' ?>
                                </span>
                            </td>
                            <td>
                                <a class="text-link" href="estoque.php?produto_id=<?= $p['id'] ?>">Entrada/saída</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>