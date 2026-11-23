<?php
require_once 'conexao.php';
require_once 'funcoes.php';

exigirLogin();

$produtos = $pdo->query("SELECT id, nome, tipo, preco, quantidade FROM produtos WHERE quantidade > 0 ORDER BY tipo, nome")->fetchAll();
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $pid = (int) ($_POST['produto_id'] ?? 0);
    $q = filter_var($_POST['quantidade'] ?? null, FILTER_VALIDATE_INT);
    $obs = trim($_POST['observacao'] ?? '');

    if ($pid < 1) {
        $erros[] = 'Selecione um produto.';
    }

    if ($q === false || $q < 1) {
        $erros[] = 'Informe uma quantidade maior que zero.';
    }

    if (mb_strlen($obs) > 255) {
        $erros[] = 'Observação muito longa.';
    }

    if (!$erros) {
        try {
            $pdo->beginTransaction();

            $l = $pdo->prepare("SELECT id, preco, quantidade FROM produtos WHERE id = ? FOR UPDATE");
            $l->execute([$pid]);
            $p = $l->fetch();

            if (!$p) {
                throw new RuntimeException('Produto não encontrado.');
            }

            if ($q > (int) $p['quantidade']) {
                throw new RuntimeException('Estoque insuficiente. Disponível: ' . $p['quantidade'] . '.');
            }

            $preco = (float) $p['preco'];
            $total = round($preco * $q, 2);

            $pdo->prepare("UPDATE produtos SET quantidade = quantidade - ? WHERE id = ?")
                ->execute([$q, $pid]);

            $pdo->prepare("INSERT INTO vendas(produto_id, quantidade, preco_unitario, total, observacao) VALUES(?, ?, ?, ?, ?)")
                ->execute([$pid, $q, $preco, $total, $obs ?: null]);

            $pdo->prepare("INSERT INTO movimentacoes(produto_id, tipo, quantidade, observacao) VALUES(?, 'saida', ?, ?)")
                ->execute([$pid, $q, 'Venda registrada' . ($obs ? ': ' . $obs : '')]);

            $pdo->commit();

            mensagem('success', 'Venda registrada no valor de ' . dinheiro($total) . '. Estoque atualizado.');
            header('Location: vendas.php');
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erros[] = $e instanceof RuntimeException ? $e->getMessage() : 'Não foi possível registrar a venda.';
        }
    }
}

$tituloPagina = 'Registrar venda | AdegaControl';
require 'topo.php';
?>
<section class="welcome">
    <div>
        <p class="eyebrow">CAIXA</p>
        <h1>Registrar venda</h1>
        <p class="muted">O sistema registra a venda e desconta o estoque automaticamente.</p>
    </div>
    <a class="button button-secondary" href="vendas.php">← Voltar</a>
</section>

<section class="panel form-panel">
    <?php if ($erros): ?>
        <div class="alert error">
            <?php foreach ($erros as $e): ?>
                <div><?= h($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!$produtos): ?>
        <p class="empty">Não há produtos com estoque disponível.</p>
    <?php else: ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">

            <label>
                Produto
                <select name="produto_id" required>
                    <option value="">Selecione...</option>
                    <?php foreach ($produtos as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ((int) ($_POST['produto_id'] ?? 0) === (int) $p['id']) ? 'selected' : '' ?>>
                            <?= h(strtoupper($p['tipo'])) ?> · <?= h($p['nome']) ?> — <?= dinheiro($p['preco']) ?> · estoque: <?= $p['quantidade'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <div class="form-grid">
                <label>
                    Quantidade
                    <input type="number" name="quantidade" min="1" required value="<?= h($_POST['quantidade'] ?? '1') ?>">
                </label>

                <label>
                    Observação (opcional)
                    <input name="observacao" maxlength="255" value="<?= h($_POST['observacao'] ?? '') ?>">
                </label>
            </div>

            <button class="button">Confirmar venda</button>
        </form>
    <?php endif; ?>
</section>
<?php require 'rodape.php'; ?>