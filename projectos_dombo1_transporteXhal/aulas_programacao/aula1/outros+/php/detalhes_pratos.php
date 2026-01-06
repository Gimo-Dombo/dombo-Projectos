<?php
include 'conexao.php';

header("Content-Type: application/json");

// Validar entrada
$id = isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']) : null;

if ($id === null) {
    echo json_encode(["erro" => "❌ ID inválido ou não informado."]);
    exit();
}

// Executa a busca no banco
$sql = "SELECT categoria, descricao, preco FROM cardapio_dia WHERE id = '$id' LIMIT 1";
$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    echo json_encode(["erro" => "❌ Nenhum prato encontrado com esse ID."]);
}

$mysqli->close();
?>