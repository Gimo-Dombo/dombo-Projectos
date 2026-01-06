<?php
require_once 'database.php';

$query = "SELECT id, tipo_veiculo, matricula FROM viaturas";
$result = $conn->query($query);

$viaturas = array();
while ($row = $result->fetch_assoc()) {
    $viaturas[] = $row;
}

echo json_encode($viaturas);

$conn->close();
?>
