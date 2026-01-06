<?php
require_once 'db.php';

$query = "SELECT id, nome FROM usuarios WHERE tipo = 'motorista'";
$result = mysqli_query($conn, $query);

$motoristas = [];
while ($row = mysqli_fetch_assoc($result)) {
    $motoristas[] = $row;
}

echo json_encode($motoristas);
?>
