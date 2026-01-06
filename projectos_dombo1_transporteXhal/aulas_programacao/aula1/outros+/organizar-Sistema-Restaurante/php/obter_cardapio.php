<?php
include __DIR__ . '/../../php/conexao.php'; // Adjusted path to conexao.php

$dados = array();
$sql = "SELECT id, categoria, nome, descricao, imagem, preco FROM cardapio_dia";
$result = mysqli_query($mysqli, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $row['imagem'] = base64_encode($row['imagem']); // Codifica a imagem binária para base64
    $dados[] = $row;
}

echo json_encode($dados);
?>
