<?php
require_once 'db.php';

$query = "SELECT id, nome FROM usuarios WHERE tipo_usuario IN ('motorista', 'cobrador')";
$result = $mysqli->query($query);

$usuarios = array();
while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row;
}

echo json_encode($usuarios);

$mysqli->close();
?>
