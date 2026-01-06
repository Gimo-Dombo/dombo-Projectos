<?php
session_start();
include "php/conexao.php";

$cargoUsuario = $_SESSION['cargo'] ?? null;

// Verificação de entrada
if (!isset($_POST['cargo'], $_POST['salario'])) {
    echo json_encode(['mensagem' => '❌ Dados incompletos.']);
    exit;
}

// Sanitização e conversão de valores
$cargo = $mysqli->real_escape_string(trim($_POST['cargo']));
$salario = isset($_POST['salario']) ? floatval($_POST['salario']) : 0;
$bonus = isset($_POST['bonus']) ? floatval($_POST['bonus']) : 0;

// Restrição para evitar alteração indevida
if ($cargoUsuario === 'patrao' && in_array($cargo, ['patrao', 'administrador'])) {
    echo json_encode(['mensagem' => '⚠ Você não tem permissão para alterar esse cargo.']);
    exit;
}

// Insere ou atualiza salário no banco
$sql = "INSERT INTO salarios_base (cargo, salario_base, bonus)
        VALUES ('$cargo', '$salario', '$bonus')
        ON DUPLICATE KEY UPDATE salario_base = '$salario', bonus = '$bonus'";

if ($mysqli->query($sql)) {
    echo json_encode(['mensagem' => '✔ Configuração de salário salva com sucesso!']);
} else {
    echo json_encode(['mensagem' => '❌ Erro ao salvar: ' . $mysqli->error]);
}

$mysqli->close();
?>