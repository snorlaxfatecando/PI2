<?php
// Configuração central da conexão PDO com MySQL.
// Em ambiente local padrão do XAMPP: usuário root e senha vazia.
// Altere estas informações se seu MySQL estiver configurado de outra forma.

$host = 'localhost';
$banco = 'adega_db';
$usuario = 'root';
$senha = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$banco};charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Não foi possível conectar ao banco de dados. Confira o MySQL e o arquivo conexao.php.');
}
