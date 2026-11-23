<?php
require_once 'conexao.php';
require_once 'funcoes.php';

exigirLogin();

$tituloPagina = 'Vendas | AdegaControl';

$faturamento = (float) $pdo->query("SELECT COALESCE(SUM(total), 0) FROM vendas")->fetchColumn();
$vendas = $pdo->query("SELECT v.id, p.nome, p.tipo, v.quantidade, v.preco_unitario, v.total, v.vendido_em FROM vendas v JOIN produtos p ON p.id = v.produto_id ORDER BY v.vendido_em DESC LIMIT 100")->fetchAll();

require 'topo.php';
?>
<section class="welcome">
    <div>
        <p class="eyebrow">REGISTRO DE VENDAS</p>
        <h1>Vendas</h1>
        <p class="muted">Histórico das vendas registradas no sistema.</p>
    </div>
    <a class="button" href="venda_nova.php">＋ Registrar venda</a>
</section>

<?php mostrarMensagem(); ?>

<section class="stats stats-two">
    <article class="stat-card">
        <span>Faturamento acumulado</span>
        <strong class="stat-money"><?= dinheiro($faturamento) ?></strong>
    </article>
    <article class="stat-card">
        <span>Vendas listadas</span>
        <strong><?= count($vendas) ?></strong>
    </article>
</section>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Histórico</h2>
            <p class="muted">Últimas 100 vendas.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nº</th>
                    <th>Produto</th>
                    <th>Tipo</th>
                    <th>Qtd.</th>
                    <th>Preço unit.</th>
                    <th>Total</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$vendas): ?>
                    <tr>
                        <td colspan="7" class="empty">Nenhuma venda registrada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($vendas as $v): ?>
                        <tr>
                            <td>#<?= $v['id'] ?></td>
                            <td class="product-name"><?= h($v['nome']) ?></td>
                            <td><?= $v['tipo'] === 'bebida' ? 'Bebida' : 'Alimento' ?></td>
                            <td><?= $v['quantidade'] ?></td>
                            <td><?= dinheiro($v['preco_unitario']) ?></td>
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