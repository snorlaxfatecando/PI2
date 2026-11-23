<?php
require_once 'conexao.php';
require_once 'funcoes.php';

exigirLogin();

$tipo = $_GET['tipo'] ?? $_POST['tipo'] ?? 'bebida';
if (!in_array($tipo, ['bebida', 'alimento'], true)) {
    $tipo = 'bebida';
}

$cats = $tipo === 'bebida'
    ? ['Vinho', 'Cerveja', 'Destilado', 'Espumante', 'Outros']
    : ['Espetinho', 'Lanche', 'Porção', 'Petisco', 'Outros'];

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $nome = trim($_POST['nome'] ?? '');
    $cat = $_POST['categoria'] ?? '';
    $ano = trim($_POST['safra_ano'] ?? '');
    $preco = str_replace(',', '.', trim($_POST['preco'] ?? ''));
    $q = trim($_POST['quantidade'] ?? '');

    if ($nome === '' || mb_strlen($nome) > 150) {
        $erros[] = 'Informe um nome válido.';
    }

    if (!in_array($cat, $cats, true)) {
        $erros[] = 'Selecione uma categoria válida.';
    }

    if ($tipo === 'bebida' && $ano !== '' && (!ctype_digit($ano) || (int) $ano < 1900 || (int) $ano > 2100)) {
        $erros[] = 'Informe um ano entre 1900 e 2100.';
    }

    if ($tipo === 'alimento') {
        $ano = '';
    }

    if (!is_numeric($preco) || (float) $preco < 0) {
        $erros[] = 'Informe um preço válido.';
    }

    if ($q === '' || filter_var($q, FILTER_VALIDATE_INT) === false || (int) $q < 0) {
        $erros[] = 'Informe quantidade inteira igual ou maior que zero.';
    }

    if (!$erros) {
        $s = $pdo->prepare("INSERT INTO produtos(tipo, nome, categoria, safra_ano, preco, quantidade) VALUES(?, ?, ?, ?, ?, ?)");
        $s->execute([
            $tipo,
            $nome,
            $cat,
            $ano === '' ? null : (int) $ano,
            $preco,
            (int) $q
        ]);

        $pid = (int) $pdo->lastInsertId();

        if ((int) $q > 0) {
            $pdo->prepare("INSERT INTO movimentacoes(produto_id, tipo, quantidade, observacao) VALUES(?, 'entrada', ?, 'Estoque inicial do cadastro')")
                ->execute([$pid, (int) $q]);
        }

        mensagem('success', 'Produto cadastrado com sucesso.');
        header('Location: ' . ($tipo === 'bebida' ? 'bebidas.php' : 'alimentos.php'));
        exit;
    }
}

$tituloPagina = 'Novo produto | AdegaControl';
require 'topo.php';
?>
<section class="welcome">
    <div>
        <p class="eyebrow">CADASTRO</p>
        <h1>Novo <?= $tipo === 'bebida' ? 'produto' : 'alimento' ?></h1>
        <p class="muted">Preencha os dados para adicionar ao estoque.</p>
    </div>
    <a class="button button-secondary" href="<?= $tipo === 'bebida' ? 'bebidas.php' : 'alimentos.php' ?>">← Voltar</a>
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
        <input type="hidden" name="tipo" value="<?= h($tipo) ?>">

        <label>
            Nome
            <input name="nome" maxlength="150" required value="<?= h($_POST['nome'] ?? '') ?>">
        </label>

        <div class="form-grid">
            <label>
                Categoria
                <select name="categoria" required>
                    <option value="">Selecione...</option>
                    <?php foreach ($cats as $c): ?>
                        <option <?= ($_POST['categoria'] ?? '') === $c ? 'selected' : '' ?>><?= h($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <?php if ($tipo === 'bebida'): ?>
                <label>
                    Safra/ano (opcional)
                    <input type="number" name="safra_ano" min="1900" max="2100" value="<?= h($_POST['safra_ano'] ?? '') ?>">
                </label>
            <?php endif; ?>

            <label>
                Preço de venda (R$)
                <input type="number" name="preco" min="0" step="0.01" required value="<?= h($_POST['preco'] ?? '') ?>">
            </label>

            <label>
                Quantidade inicial
                <input type="number" name="quantidade" min="0" step="1" required value="<?= h($_POST['quantidade'] ?? '0') ?>">
            </label>
        </div>

        <button class="button">Salvar produto</button>
    </form>
</section>
<?php require 'rodape.php'; ?>