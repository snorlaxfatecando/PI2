<?php
require_once 'conexao.php';
require_once 'funcoes.php';

exigirLogin();

$tituloPagina = 'Visão geral | AdegaControl';

$totalProdutos = (int) $pdo->query("SELECT COUNT(*) FROM produtos")->fetchColumn();
$totalUnidades = (int) $pdo->query("SELECT COALESCE(SUM(quantidade), 0) FROM produtos")->fetchColumn();
$baixo = (int) $pdo->query("SELECT COUNT(*) FROM produtos WHERE quantidade <= 5")->fetchColumn();
$vendasHoje = (float) $pdo->query("SELECT COALESCE(SUM(total), 0) FROM vendas WHERE DATE(vendido_em) = CURDATE()")->fetchColumn();
$ultimas = $pdo->query("SELECT v.id, p.nome, v.quantidade, v.total, v.vendido_em FROM vendas v JOIN produtos p ON p.id = v.produto_id ORDER BY v.vendido_em DESC LIMIT 6")->fetchAll();

require 'topo.php';
?>
<section class="welcome">
    <div>
        <p class="eyebrow">PAINEL DE CONTROLE</p>
        <h1>Visão geral</h1>
        <p class="muted">Resumo do estoque e das vendas da sua adega.</p>
    </div>
    <div class="quick-actions">
        <a class="button" href="produto_novo.php">＋ Novo produto</a>
        <a class="button button-secondary" href="venda_nova.php">Registrar venda</a>
    </div>
</section>

<?php mostrarMensagem(); ?>

<section class="stats">
    <article class="stat-card">
        <span>Produtos cadastrados</span>
        <strong><?= $totalProdutos ?></strong>
    </article>
    <article class="stat-card">
        <span>Unidades em estoque</span>
        <strong><?= $totalUnidades ?></strong>
    </article>
    <article class="stat-card">
        <span>Estoque baixo (≤ 5)</span>
        <strong><?= $baixo ?></strong>
    </article>
    <article class="stat-card">
        <span>Vendas de hoje</span>
        <strong class="stat-money"><?= dinheiro($vendasHoje) ?></strong>
    </article>
</section>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Vendas recentes</h2>
            <p class="muted">Últimas operações registradas.</p>
        </div>
        <a class="text-link" href="vendas.php">Ver todas</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Venda</th>
                    <th>Produto</th>
                    <th>Qtd.</th>
                    <th>Total</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$ultimas): ?>
                    <tr>
                        <td colspan="5" class="empty">Nenhuma venda registrada ainda.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($ultimas as $v): ?>
                        <tr>
                            <td>#<?= $v['id'] ?></td>
                            <td class="product-name"><?= h($v['nome']) ?></td>
                            <td><?= $v['quantidade'] ?></td>
                            <td><?= dinheiro($v['total']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($v['vendido_em'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require 'rodape.php'; ?>