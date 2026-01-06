<<?php
include include 'database.php';

$query = "SELECT * FROM rotas";
$result = $mysqli->query($query);

$rotas = [];
while ($row = $result->fetch_assoc()) {
    $rotas[] = $row;
}

header('Content-Type: application/json');
echo json_encode($rotas);
?>
