<?php
include __DIR__ . '/../php/conexao.php';

$id = $_POST['id'];
$quantidade_retirar = $_POST['quantidade'];
$tipo = $_POST['tipo'];

$itens_por_caixa = isset($_POST['itens_por_caixa']) ? $_POST['itens_por_caixa'] : 1;
if ($tipo == 'caixa') {
    $quantidade_retirar = $quantidade_retirar * $itens_por_caixa;
}

// Buscar produto
$sql = "SELECT * FROM estoque WHERE id = $id";
$result = $mysqli->query($sql);

if ($result->num_rows == 0) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Produto não encontrado']);
    exit;
}

$row = $result->fetch_assoc();
$quantidade_atual = $row['quantidade'];
$nome_produto = $row['nome_produto'];

if ($quantidade_retirar > $quantidade_atual) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Estoque insuficiente para retirada']);
    exit;
}

// Atualizar estoque
$nova_quantidade = $quantidade_atual - $quantidade_retirar;
$sql_update = "UPDATE estoque SET quantidade = $nova_quantidade WHERE id = $id";
$mysqli->query($sql_update);

// REGISTRAR NO HISTÓRICO
$sql_historico = "INSERT INTO historico_estoque (nome_produto, tipo, quantidade)
                  VALUES ('$nome_produto', 'Retirado', $quantidade_retirar)";
$mysqli->query($sql_historico);

echo json_encode(['status' => 'sucesso']);
?>
