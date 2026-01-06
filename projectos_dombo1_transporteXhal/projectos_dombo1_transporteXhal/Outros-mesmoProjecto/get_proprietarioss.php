<?php
require_once 'db.php';

// Consultar os proprietários cadastrados
$query = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'proprietario'";
$result = $mysqli->query($query);

$proprietarios = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $proprietarios[] = $row;
    }
}

// Retornar os dados em formato JSON
echo json_encode($proprietarios);

$mysqli->close();
?>
