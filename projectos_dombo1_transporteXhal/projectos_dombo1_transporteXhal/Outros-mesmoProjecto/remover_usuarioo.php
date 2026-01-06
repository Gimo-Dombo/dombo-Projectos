<?php
include 'db.php';
session_start();

// Verificar se o ID do usuário foi passado
if (!isset($_GET['id'])) {
    die("ID do usuário não fornecido.");
}

$userId = intval($_GET['id']);

// Remover o usuário do banco de dados
$sql = "DELETE FROM usuarios WHERE id = $userId";

if ($mysqli->query($sql) === TRUE) {
    echo "Usuário removido com sucesso.";
} else {
    echo "Erro ao remover usuário: " . $mysqli->error;
}

$mysqli->close();
?>
