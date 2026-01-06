<?php
header('Content-Type: application/json');
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php
session_start();
/*  if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(["mensagem" => "Acesso negado."]);
    exit;
}  
// Verifica se o usuário tem permissão  
    if (!isset($_SESSION['cargo'])) {
    echo json_encode(["mensagem" => "Acesso negado."]);
    exit;
}  */

$sql = "SELECT nome, cargo FROM usuarios WHERE estado = 'activo' ORDER BY nome ASC";
$result = $mysqli->query($sql);

$funcionarios = [];
while ($row = $result->fetch_assoc()) {
    $funcionarios[] = $row;
}

echo json_encode($funcionarios);
$mysqli->close();
?>
