<?php
require_once 'database.php';

$query = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'passageiro'";
$result = $conn->query($query);

$usuarios = array();
while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row;
}

echo json_encode($usuarios);

$conn->close();
?>
