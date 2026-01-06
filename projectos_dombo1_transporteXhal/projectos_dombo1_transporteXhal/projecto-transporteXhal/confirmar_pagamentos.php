<?php
include 'db.php';
session_start();
/*
 if ($_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit();
}
    */
    

$pagamentoId = $_GET['id'];
$sqlUpdate = "UPDATE pagamentos SET status_pagamento = 'Pago' WHERE id = '$pagamentoId'";

if (mysqli_query($mysqli, $sqlUpdate)) {
    echo "Pagamento confirmado com sucesso!";
    header('Location: pagamentos.php');
} else {
    echo "Erro ao confirmar pagamento.";
}
?>