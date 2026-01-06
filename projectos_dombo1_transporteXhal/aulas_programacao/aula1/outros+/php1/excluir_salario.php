<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['cargo'])) {
    echo json_encode(["mensagem" => "Acesso negado."]);
    exit;
}

include __DIR__ . '/../php/conexao.php';

$cargo = trim($_POST['cargo'] ?? '');

if ($cargo === '') {
    echo json_encode(["mensagem" => "Cargo inválido."]);
    exit;
}

$sql = "DELETE FROM salarios_base WHERE cargo = '$cargo'";
if (mysqli_query($mysqli, $sql)) {
    echo json_encode(["mensagem" => "Salário do cargo removido com sucesso."]);
} else {
    echo json_encode(["mensagem" => "Erro ao excluir: " . mysqli_error($mysqli)]);
}
?>
