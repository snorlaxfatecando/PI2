<?php
require_once 'conexao.php';
require_once 'funcoes.php';

exigirLogin();

$id = (int) ($_GET['produto_id'] ?? 0);
$s = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$s->execute([$id]);
$p = $s->fetch();

if (!$p) {
    mensagem('error', 'Produto não encontrado.');
    header('Location: index.php');
    exit;
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $tipo = $_POST['tipo'] ?? '';
    $q = filter_var($_POST['quantidade'] ?? null, FILTER_VALIDATE_INT);
    $obs = trim($_POST['observacao'] ?? '');

    if (!in_array($tipo, ['entrada', 'saida'], true)) {
        $erros[] = 'Selecione entrada ou saída.';
    }

    if ($q === false || $q < 1) {
        $erros[] = 'A quantidade deve ser maior que zero.';
    }

    if (mb_strlen($obs) > 255) {
        $erros[] = 'A observação pode ter até 255 caracteres.';
    }

    if (!$erros) {
        try {
            $pdo->beginTransaction();

            $l = $pdo->prepare("SELECT quantidade FROM produtos WHERE id = ? FOR UPDATE");
            $l->execute([$id]);
            $saldo = (int) $l->fetchColumn();

            if ($tipo === 'saida' && $q > $saldo) {
                throw new RuntimeException('Estoque insuficiente. Saldo atual: ' . $saldo . '.');
            }

            $novo = $tipo === 'entrada' ? $saldo + $q : $saldo - $q;

            $pdo->prepare("UPDATE produtos SET quantidade = ? WHERE id = ?")
                ->execute([$novo, $id]);

            $pdo->prepare("INSERT INTO movimentacoes(produto_id, tipo, quantidade, observacao) VALUES(?, ?, ?, ?)")
                ->execute([$id, $tipo, $q, $obs ?: null]);

            $pdo->commit();

            mensagem('success', 'Estoque atualizado. Novo saldo: ' . $novo . '.');
            header('Location: ' . ($p['tipo'] === 'bebida' ? 'bebidas.php' : 'alimentos.php'));
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erros[] = $e instanceof RuntimeException ? $e->getMessage() : 'Não foi possível atualizar o estoque.';
        }
    }
}

$tituloPagina = 'Movimentar estoque | AdegaControl';
require 'topo.php';
?>
<section class="welcome">
    <div>
        <p class="eyebrow">CONTROLE DE ESTOQUE</p>
        <h1>Entrada / saída</h1>
        <p class="muted"><?= h($p['nome']) ?> · Saldo atual: <strong><?= $p['quantidade'] ?></strong></p>
    </div>
    <a class="button button-secondary" href="<?= $p['tipo'] === 'bebida' ? 'bebidas.php' : 'alimentos.php' ?>">← Voltar</a>
</section>

<section class="panel form-panel">
    <?php if ($erros): ?>
        <div class="alert error">
            <?php foreach ($erros as $e): ?>
                <div><?= h($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">

        <div class="form-grid">
            <label>
                Tipo
                <select name="tipo" required>
                    <option value="">Selecione...</option>
                    <option value="entrada">Entrada</option>
                    <option value="saida">Saída</option>
                </select>
            </label>

            <label>
                Quantidade
                <input type="number" name="quantidade" min="1" required>
            </label>
        </div>

        <label>
            Observação (opcional)
            <input name="observacao" maxlength="255" placeholder="Ex.: reposição do fornecedor">
        </label>

        <button class="button">Confirmar movimentação</button>
    </form>
</section>
<?php require 'rodape.php'; ?>