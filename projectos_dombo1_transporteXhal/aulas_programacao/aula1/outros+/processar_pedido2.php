<?php
require 'php/conexao.php';
header("Content-Type: application/json");

session_start();

// Validação de permissão
if (!isset($_SESSION['usuario']) || empty($_SESSION['usuario'])) {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ Acesso negado. Faça login para continuar."]);
    exit();
}

// Recebe e sanitiza os dados
$mesa = isset($_POST['mesa']) ? $mysqli->real_escape_string(trim($_POST['mesa'])) : '';
$funcionario = isset($_POST['funcionario']) ? $mysqli->real_escape_string(trim($_POST['funcionario'])) : '';
$pratos = isset($_POST['pratos']) ? $_POST['pratos'] : [];
$bebidas = isset($_POST['bebidas']) ? $_POST['bebidas'] : [];

if ($mesa === '' || $funcionario === '') {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ Número da mesa e funcionário são obrigatórios."]);
    exit();
}

// Processa os pedidos
$pedidosInseridos = 0;

foreach ($pratos as $id => $quantidade) {
    if ($quantidade > 0 && is_numeric($quantidade)) {
        $sql = "INSERT INTO pedidos (mesa, funcionario, prato_id, quantidade) VALUES ('$mesa', '$funcionario', '$id', '$quantidade')";
        if ($mysqli->query($sql)) {
            $pedidosInseridos++;
        }
    }
}

foreach ($bebidas as $id => $quantidade) {
    if ($quantidade > 0 && is_numeric($quantidade)) {
        $sql = "INSERT INTO pedidos (mesa, funcionario, bebida_id, quantidade) VALUES ('$mesa', '$funcionario', '$id', '$quantidade')";
        if ($mysqli->query($sql)) {
            $pedidosInseridos++;
        }
    }
}

// Responde com status
if ($pedidosInseridos > 0) {
    echo json_encode(["sucesso" => true, "mensagem" => "✅ Pedido enviado com sucesso!"]);
} else {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ Nenhum item válido foi selecionado."]);
}

$mysqli->close();
?>