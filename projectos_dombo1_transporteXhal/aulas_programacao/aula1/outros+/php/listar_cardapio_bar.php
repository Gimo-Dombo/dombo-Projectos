<?php
require 'conexao.php';

header("Content-Type: application/json");

$sql = "SELECT id, nome, categoria, descricao, preco, imagem FROM cardapio_bar ORDER BY id DESC"; // Se `data_registro` não existir, usa `id`

$result = $mysqli->query($sql);

if (!$result) {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ Erro ao buscar bebidas: " . $mysqli->error]);
    exit();
}

$bebidas = [];

while ($row = $result->fetch_assoc()) {
    $bebidas[] = $row;
}

echo json_encode($bebidas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

$mysqli->close();
?>