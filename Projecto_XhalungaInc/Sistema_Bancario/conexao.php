<?php
$servidor = "127.0.0.1";
$usuario = "root";
$senha = "root";
$banco = "sistema_bancario";

// Estabelecendo conexão
$mysqli = new mysqli($servidor, $usuario, $senha, $banco, 3306);

// Verificando conexão
if ($mysqli->connect_error) {
    die("Erro de conexão: " . $mysqli->connect_error);
} else {
    echo "Conexão bem-sucedida!";
}
?>