<?php
require_once 'conexao.php';
require_once 'funcoes.php';

exigirLogin();

$tituloPagina = 'Alimentos | AdegaControl';
$tipoProduto = 'alimento';
$tituloLista = 'Alimentos';

require 'topo.php';
require 'produtos_lista.php';
require 'rodape.php';