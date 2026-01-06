<?php
require_once 'db.php';

$query = "SELECT id, partida, destino FROM rotas";
$result = $mysqli->query($query);

$rotas = array();
while ($row = $result->fetch_assoc()) {
    $rotas[] = $row;
}

echo json_encode($rotas);

$mysqli->close();
?>
