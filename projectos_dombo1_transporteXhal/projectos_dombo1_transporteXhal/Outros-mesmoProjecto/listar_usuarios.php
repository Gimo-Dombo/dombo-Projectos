<?php
header('Content-Type: application/json');
session_start();

// Verificar se o usuário é admin
if (!isset($_SESSION['username']) || $_SESSION['tipo_usuario'] !== 'admin') {
    echo json_encode(["status" => "erro", "mensagem" => "Acesso negado."]);
    exit();
}

include('db.php');

$sql_usuarios = "SELECT * FROM usuarios"; // Aqui é onde você pode adicionar filtros se necessário
$result_usuarios = $mysqli->query($sql_usuarios);

$usuarios = [];
while ($row = $result_usuarios->fetch_assoc()) {
    $usuarios[] = $row;
}

echo json_encode(["status" => "sucesso", "usuarios" => $usuarios]);

$mysqli->close();
?>