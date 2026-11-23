<?php
require_once __DIR__ . '/funcoes.php';
exigirLogin();

$paginaAtual = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($tituloPagina ?? 'AdegaControl') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php">
            <span class="brand-mark">A</span>
            <span>Adega<span class="brand-light">Control</span></span>
        </a>

        <nav>
            <a class="<?= $paginaAtual === 'index.php' ? 'active' : '' ?>" href="index.php">Visão geral</a>
            <a class="<?= $paginaAtual === 'bebidas.php' ? 'active' : '' ?>" href="bebidas.php">Bebidas</a>
            <a class="<?= $paginaAtual === 'alimentos.php' ? 'active' : '' ?>" href="alimentos.php">Alimentos</a>
            <a class="<?= $paginaAtual === 'vendas.php' ? 'active' : '' ?>" href="vendas.php">Vendas</a>
        </nav>

        <div class="user-area">
            <span><?= h($_SESSION['usuario_nome'] ?? 'Proprietário') ?></span>
            <a class="logout-link" href="sair.php">Sair</a>
        </div>
    </header>
    <main class="container">