<?php
include 'db.php'; // Arquivo de conexão com o banco de dados

// Consulta para total de usuários
$sqlUsuarios = "SELECT COUNT(*) AS total FROM usuarios";
// Consulta para total de atividades
$sqlAtividades = "SELECT COUNT(*) AS total FROM atividades";

// Executa as consultas
$totalUsuarios = mysqli_fetch_assoc(mysqli_query($mysqli, $sqlUsuarios))['total'];
$totalAtividades = mysqli_fetch_assoc(mysqli_query($mysqli, $sqlAtividades))['total'];

// Retorna os dados em formato JSON
echo json_encode([
    "total_usuarios" => $totalUsuarios,
    "total_atividades" => $totalAtividades
]);
?>