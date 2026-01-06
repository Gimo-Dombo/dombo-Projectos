<?php
require_once 'database.php';

$viatura_id = $_GET['viatura_id'];

$query = "SELECT gps FROM viaturas WHERE id = $viatura_id";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode(['latitude' => 0, 'longitude' => 0]);
}

$conn->close();
?>
