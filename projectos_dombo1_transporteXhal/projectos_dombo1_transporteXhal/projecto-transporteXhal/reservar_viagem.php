<?php
include 'db.php';
session_start();

/* if ($_SESSION['tipo'] !== 'passageiro') {
    header('Location: login22.php');
    exit();
}
    */

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $viagemId = $_GET['id'];
    $usuarioId = $_SESSION['id'];

    // Registrar a reserva
    $sqlReserva = "INSERT INTO reservas (usuario_id, tarefa_id) VALUES ($usuarioId, $viagemId)";
    if (mysqli_query($mysqli, $sqlReserva)) {
        echo "Reserva realizada com sucesso!";
    } else {
        echo "Erro ao realizar a reserva.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar Viagem</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Reserva de Viagem</h1>
        <p>Você reservou a viagem com sucesso! Fique atento ao horário de início.</p>
        <a href="passageiro_dashboard.php" class="btn btn-primary">Voltar ao Dashboard</a>
    </div>
</body>
</html>