<?php
include 'database.php';

$result = $mysqli->query("SELECT * FROM rotas");
$rotas = [];
while ($row = $result->fetch_assoc()) {
    $rotas[] = $row;
}
echo json_encode($rotas);
?>