<?php
header('Content-Type: application/json');
session_start();

// Verificar se o usuário é admin
if (!isset($_SESSION['username']) || $_SESSION['tipo_usuario'] !== 'admin') {
    echo json_encode(["status" => "erro", "mensagem" => "Acesso negado."]);
    exit();
}

$mysqli = new mysqli("localhost", "root", "", "sistema_transportes");

if ($mysqli->connect_error) {
    echo json_encode(["status" => "erro", "mensagem" => "Erro ao conectar ao banco de dados: " . $mysqli->connect_error]);
    exit();
}

$usuario_id = $_POST['usuario_id'];
$novo_status = $_POST['status']; // Ativo ou Inativo

$sql_editar = "UPDATE usuarios SET status = '$novo_status' WHERE id = $usuario_id";
if ($mysqli->query($sql_editar) === TRUE) {
    echo json_encode(["status" => "sucesso", "mensagem" => "Usuário atualizado com sucesso."]);
} else {
    echo json_encode(["status" => "erro", "mensagem" => "Erro ao atualizar o usuário: " . $mysqli->error]);
}

$mysqli->close();
?>