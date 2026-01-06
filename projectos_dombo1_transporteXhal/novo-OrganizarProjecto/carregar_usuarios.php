<?php
include 'database.php';

$sql = "SELECT id, nome, email, tipo_usuario, foto_perfil FROM usuarios ORDER BY tipo_usuario, nome";
$result = mysqli_query($conn, $sql);

$usuarios = [];
while ($row = mysqli_fetch_assoc($result)) {
    $usuarios[] = $row;
}

echo json_encode($usuarios);
?>