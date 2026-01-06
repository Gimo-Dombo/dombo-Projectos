<?php
include 'db.php';

$sql = "SELECT id, nome, email, tipo_usuario FROM usuarios ORDER BY tipo_usuario, nome";
$result = mysqli_query($mysqli, $sql);

$usuarios = [];
while ($row = mysqli_fetch_assoc($result)) {
    $usuarios[] = $row;
}

echo json_encode($usuarios);
?>