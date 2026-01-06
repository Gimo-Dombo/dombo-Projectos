<?php
include 'db.php';

$sql = "SELECT id, nome, email, tipo FROM utilizadores ORDER BY tipo, nome";
$result = mysqli_query($mysqli, $sql);

$usuarios = [];
while ($row = mysqli_fetch_assoc($result)) {
    $usuarios[] = $row;
}

echo json_encode($usuarios);
?>