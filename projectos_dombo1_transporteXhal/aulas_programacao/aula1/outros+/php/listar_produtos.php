<?php
require 'conexao.php'; // Inclui o arquivo de conexão com o banco de dados

$sql = "SELECT * FROM cardapio_bar ORDER BY data_registro DESC";
$result = $mysqli->query($sql);

$bebidas = [];

while ($row = $result->fetch_assoc()) {
  $bebidas[] = $row;
}

echo json_encode($bebidas);
$mysqli->close();
?>
