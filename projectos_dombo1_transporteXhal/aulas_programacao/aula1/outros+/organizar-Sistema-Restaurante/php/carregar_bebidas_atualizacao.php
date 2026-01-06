<?php
header('Content-Type: application/json');
include __DIR__ . '/../../php/conexao.php'; // Adjusted path to conexao.php

// Verify if ID parameter exists
if (!isset($_GET['usuario_id']) || !is_numeric($_GET['usuario_id'])) {
    http_response_code(400);
    die(json_encode(['error' => 'ID inválido ou não fornecido']));
}

$id = (int)$_GET['usuario_id'];

// Query to get the drink data
$sql = "SELECT id, nome, categoria, descricao, preco, 
               IF(imagem IS NOT NULL, 1, 0) AS has_image, 
               DATE_FORMAT(data_registro, '%d/%m/%Y %H:%i') AS data_formatada 
        FROM cardapio_bar 
        WHERE id = $id";

$result = mysqli_query($mysqli, $sql);

if (!$result) {
    http_response_code(500);
    die(json_encode(['error' => 'Erro ao consultar o banco de dados: ' . mysqli_error($mysqli)]));
}

if (mysqli_num_rows($result) === 0) {
    http_response_code(404);
    die(json_encode(['error' => 'Bebida não encontrada']));
}

$bebida = mysqli_fetch_assoc($result);

// If drink has image, get it as base64
if ($bebida['has_image']) {
    $sql_image = "SELECT imagem FROM cardapio_bar WHERE id = $id";
    $result_image = mysqli_query($mysqli, $sql_image);
    
    if ($result_image && $row_image = mysqli_fetch_assoc($result_image)) {
        $bebida['imagem_base64'] = base64_encode($row_image['imagem']);
    }
}

// Format price with comma as decimal separator
$bebida['preco_formatado'] = number_format($bebida['preco'], 2, ',', '.');

// Return the drink data
echo json_encode([
    'success' => true,
    'data' => $bebida
]);

mysqli_close($mysqli);
?>