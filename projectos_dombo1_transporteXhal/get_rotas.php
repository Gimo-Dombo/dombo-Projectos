<?php
require_once 'database.php';

$query = "SELECT id, ponto_partida, ponto_destino FROM rota";
$result = $conn->query($query);

$rotas = array();
while ($row = $result->fetch_assoc()) {
    $rotas[] = $row;
}

echo json_encode($rotas);

$conn->close();
?>
