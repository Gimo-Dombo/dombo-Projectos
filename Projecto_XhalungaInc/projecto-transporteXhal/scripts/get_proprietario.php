<?php
require_once 'database.php';

$query = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'proprietario'";
$result = $conn->query($query);

$proprietarios = array();
while ($row = $result->fetch_assoc()) {
    $proprietarios[] = $row;
}

echo json_encode($proprietarios);

$conn->close();
?>
