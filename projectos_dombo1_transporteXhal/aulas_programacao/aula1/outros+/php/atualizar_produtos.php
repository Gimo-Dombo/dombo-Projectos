<?php
require 'conexao.php';

header("Content-Type: application/json");

// Validação e sanitização dos dados recebidos
$id_produto = isset($_POST['selecionar_produto']) && is_numeric($_POST['selecionar_produto']) ? intval($_POST['selecionar_produto']) : null;
$quantidade = isset($_POST['quantidade']) && is_numeric($_POST['quantidade']) ? intval($_POST['quantidade']) : null;
$unidade = isset($_POST['unidade']) ? $mysqli->real_escape_string(trim($_POST['unidade'])) : '';

if ($id_produto === null || $quantidade === null || $quantidade < 0) {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ ID de produto inválido ou quantidade não especificada corretamente."]);
    exit();
}

// Atualiza o produto no banco de dados
$sql = "UPDATE produtos SET quantidade = '$quantidade', extensao_produto = '$unidade' WHERE id_produto = '$id_produto'";

if ($mysqli->query($sql)) {
    echo json_encode(["sucesso" => true, "mensagem" => "✅ Produto atualizado com sucesso!", "nova_quantidade" => $quantidade]);
} else {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ Erro ao atualizar produto: " . $mysqli->error]);
}

$mysqli->close();
?>