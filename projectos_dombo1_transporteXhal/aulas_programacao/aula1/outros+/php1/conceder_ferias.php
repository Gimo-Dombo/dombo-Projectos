<?php
header('Content-Type: application/json');
session_start();
if ($_SESSION['cargo'] !== 'patrao') {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Acesso não autorizado.']);
    exit;
}

include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

$id = intval($_POST['id']);
$data_inicio = date('Y-m-d');
$data_fim = date('Y-m-d', strtotime('+30 days'));

$sql = "INSERT INTO ferias (id_funcionario, data_inicio, data_fim) VALUES ($id, '$data_inicio', '$data_fim')";
if (mysqli_query($mysqli, $sql)) {
    echo json_encode(['status' => 'sucesso', 'mensagem' => 'Férias concedidas com sucesso.']);
} else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao conceder férias.']);
}
