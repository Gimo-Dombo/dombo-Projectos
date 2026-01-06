<?php
require_once 'database.php';

$query = "SELECT id, partida, destino FROM rotas";
$result = $conn->query($query);

$rotas = array();
while ($row = $result->fetch_assoc()) {
    $rotas[] = $row;
}

echo json_encode($rotas);

$conn->close();
?>
