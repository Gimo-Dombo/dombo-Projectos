<?php
require_once 'db.php';

$query = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'proprietario'";
$result = $mysqli->query($query);

$proprietarios = array();
while ($row = $result->fetch_assoc()) {
    $proprietarios[] = $row;
}

echo json_encode($proprietarios);

$mysqli->close();
?>
