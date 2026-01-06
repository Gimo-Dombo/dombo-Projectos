<?php
header('Content-Type: application/json');
session_start();

// Verificar se o usuário é admin
if (!isset($_SESSION['username']) || $_SESSION['tipo_usuario'] !== 'admin') {
    echo json_encode(["status" => "erro", "mensagem" => "Acesso negado."]);
    exit();
}
include('db.php');

$sql_viagens = "SELECT v.id, v.data, v.ponto_partida, v.ponto_chegada, v.feedback, m.nome AS motorista
                FROM viagens v
                JOIN motoristas m ON v.motorista_id = m.id
                ORDER BY v.data DESC";
$result_viagens = $mysqli->query($sql_viagens);

$viagens = [];
while ($row = $result_viagens->fetch_assoc()) {
    $viagens[] = $row;
}

echo json_encode(["status" => "sucesso", "viagens" => $viagens]);

$mysqli->close();
?>