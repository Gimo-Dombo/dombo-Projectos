<?php
include 'db.php';

$sqlUsuarios = "SELECT COUNT(*) AS total FROM usuarios";
$sqlAtividades = "SELECT COUNT(*) AS total FROM atividades";

$totalUsuarios = mysqli_fetch_assoc(mysqli_query($mysqli, $sqlUsuarios))['total'];
$totalAtividades = mysqli_fetch_assoc(mysqli_query($mysqli, $sqlAtividades))['total'];

echo json_encode([
    "total_usuarios" => $totalUsuarios,
    "total_atividades" => $totalAtividades
]);
?>