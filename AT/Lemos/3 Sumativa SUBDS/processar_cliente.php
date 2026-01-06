<?php
session_start();
require 'funcoes.php'; // Inclua as funções para manipular a fila

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $tipo_cliente = $_POST['tipo_cliente'] ?? '';
    $tipo_servico = $_POST['tipo_servico'] ?? '';
    
    if (!empty($nome) && !empty($tipo_cliente) && !empty($tipo_servico)) {
        $mensagem = adicionarCliente($nome, $tipo_cliente, $tipo_servico);
    } else {
        $mensagem = 'Preencha todos os campos!';
    }
    $_SESSION['mensagem'] = $mensagem;
    header('Location: adicionar_cliente.php');
    exit;
}
