<?php
include 'php/conexao.php'; // Inclui o arquivo de conexão com o banco de dados

$pratos = [];
$bebidas = [];

$prato_sql = $mysqli->query("SELECT nome, preco FROM cardapio_dia");
while ($row = $prato_sql->fetch_assoc()) {
    $pratos[] = $row;
}

$bebida_sql = $mysqli->query("SELECT nome, preco FROM cardapio_bar");
while ($row = $bebida_sql->fetch_assoc()) {
    $bebidas[] = $row;
}

echo json_encode(["pratos" => $pratos, "bebidas" => $bebidas]);
?>
