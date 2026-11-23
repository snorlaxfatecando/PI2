<?php
require_once 'conexao.php';
require_once 'funcoes.php';

exigirLogin();

$tituloPagina = 'Bebidas | AdegaControl';
$tipoProduto = 'bebida';
$tituloLista = 'Bebidas';

require 'topo.php';
require 'produtos_lista.php';
require 'rodape.php';