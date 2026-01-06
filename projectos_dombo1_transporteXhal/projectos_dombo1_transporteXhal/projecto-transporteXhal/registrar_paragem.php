<?php
include 'db.php';
session_start();

// Verificar se o usuário é proprietário
/* if ($_SESSION['tipo'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}

// Verificar se o usuário está logado
 if (!isset($_SESSION['utilizador_id'])) {
    header('Location: login22.php');
    exit();
}
    */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tarefa_id = $_POST['tarefa_id'];
    $localizacao = $_POST['localizacao'];
    $estado = $_POST['estado'];
    $horario = $_POST['horario'];

    $sql = "INSERT INTO paragens (tarefa_id, localizacao, estado, horario) VALUES ('$tarefa_id', '$localizacao', '$estado', '$horario')";

    if (mysqli_query($mysqli, $sql)) {
        header('Location: proprietario_dashboard.php');
        exit();
    } else {
        echo "Erro ao registrar paragem: " . mysqli_error($mysqli);
    }
}
?>
