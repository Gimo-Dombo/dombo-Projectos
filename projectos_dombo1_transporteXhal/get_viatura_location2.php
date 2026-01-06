<?php
require 'database.php';

$viatura_id = intval($_GET['viatura_id']); // Segurança para evitar injeção
$sql = "SELECT latitude, longitude FROM viaturas WHERE id = $viatura_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $location = $result->fetch_assoc();
    echo json_encode($location);
} else {
    echo json_encode(["latitude" => 0, "longitude" => 0]); // Localização padrão
}

$conn->close();
?>
