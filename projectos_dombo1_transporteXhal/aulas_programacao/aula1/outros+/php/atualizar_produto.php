<?php
require 'conexao.php';

header("Content-Type: application/json");

// Validação e sanitização dos dados recebidos
$id_produto = isset($_POST['selecionar_produto']) && is_numeric($_POST['selecionar_produto']) ? intval($_POST['selecionar_produto']) : null;
$quantidade_adicional = isset($_POST['quantidade']) && is_numeric($_POST['quantidade']) ? intval($_POST['quantidade']) : null;

if ($id_produto === null || $quantidade_adicional === null || $quantidade_adicional <= 0) {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ ID de produto inválido ou quantidade não especificada corretamente."]);
    exit();
}

// Verifica a quantidade atual
$sql_verifica = "SELECT quantidade FROM produtos WHERE id_produto = '$id_produto'";
$result = $mysqli->query($sql_verifica);

if ($result && $result->num_rows > 0) {
    $dados = $result->fetch_assoc();
    $nova_quantidade = $dados['quantidade'] + $quantidade_adicional;

    // Atualiza a quantidade no banco de dados
    $sql_update = "UPDATE produtos SET quantidade = '$nova_quantidade' WHERE id_produto = '$id_produto'";

    if ($mysqli->query($sql_update)) {
        echo json_encode(["sucesso" => true, "mensagem" => "✅ Produto atualizado com sucesso!", "nova_quantidade" => $nova_quantidade]);
    } else {
        echo json_encode(["sucesso" => false, "mensagem" => "❌ Erro ao atualizar produto: " . $mysqli->error]);
    }
} else {
    echo json_encode(["sucesso" => false, "mensagem" => "⚠️ Produto não encontrado."]);
}

$mysqli->close();
?>