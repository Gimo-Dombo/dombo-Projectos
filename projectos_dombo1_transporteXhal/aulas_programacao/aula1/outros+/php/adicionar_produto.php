<?php
require 'conexao.php';

header("Content-Type: application/json");

// Verificação e sanitização dos dados
$nome = isset($_POST['nome_produto']) ? $mysqli->real_escape_string(trim($_POST['nome_produto'])) : '';
$extensao = isset($_POST['extensao_produto']) ? $mysqli->real_escape_string(trim($_POST['extensao_produto'])) : '';
$quantidade = isset($_POST['quantidade']) ? intval($_POST['quantidade']) : 0;
$preco_compra = isset($_POST['preco_compra']) ? floatval($_POST['preco_compra']) : 0.00;
$preco_venda = isset($_POST['preco_venda']) ? floatval($_POST['preco_venda']) : 0.00;
$data_validade = isset($_POST['data_validade']) ? $mysqli->real_escape_string($_POST['data_validade']) : NULL;
$data_fabricacao = isset($_POST['data_fabricacao']) ? $mysqli->real_escape_string($_POST['data_fabricacao']) : NULL;
$fornecedor = isset($_POST['fornecedor']) ? $mysqli->real_escape_string(trim($_POST['fornecedor'])) : '';
$localizacao = isset($_POST['localizacao']) ? $mysqli->real_escape_string(trim($_POST['localizacao'])) : '';
$observacoes = isset($_POST['observacoes']) ? $mysqli->real_escape_string(trim($_POST['observacoes'])) : '';

// Validação básica
if ($nome === '' || $quantidade <= 0 || $preco_compra <= 0 || $preco_venda <= 0) {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ Preencha os campos obrigatórios corretamente."]);
    exit();
}

// Inserção segura no banco de dados
$sql = "INSERT INTO produtos (nome_produto, extensao_produto, quantidade, preco_compra, preco_venda, 
        data_validade, data_fabricacao, fornecedor, localizacao, observacoes) 
        VALUES ('$nome', '$extensao', '$quantidade', '$preco_compra', '$preco_venda', 
        '$data_validade', '$data_fabricacao', '$fornecedor', '$localizacao', '$observacoes')";

if ($mysqli->query($sql)) {
    echo json_encode(["sucesso" => true, "mensagem" => "✅ Produto adicionado com sucesso!"]);
} else {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ Erro ao adicionar produto: " . $mysqli->error]);
}

$mysqli->close();
?>