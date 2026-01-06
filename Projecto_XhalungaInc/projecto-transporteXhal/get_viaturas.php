<?php
require_once 'db.php';

$query = "SELECT id, matricula FROM viaturas";
$result = $mysqli->query($query);

$viaturas = array();
while ($row = $result->fetch_assoc()) {
    $viaturas[] = $row;
}

echo json_encode($viaturas);

$mysqli->close();
?>
