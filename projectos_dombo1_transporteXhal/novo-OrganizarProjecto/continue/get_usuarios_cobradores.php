<?php
require_once 'db.php';

$query = "SELECT id, nome FROM usuarios WHERE tipo = 'cobrador'";
$result = mysqli_query($conn, $query);

$cobradores = [];
while ($row = mysqli_fetch_assoc($result)) {
    $cobradores[] = $row;
}

echo json_encode($cobradores);
?>
