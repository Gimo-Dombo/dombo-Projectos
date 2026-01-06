<?php
require 'database.php';

$viatura_id = intval($_POST['viatura_id']);
$motorista_id = intval($_POST['motorista_id']);
$cobrador_id = intval($_POST['cobrador_id']);
$hora_partida = $conn->real_escape_string($_POST['hora_partida']);
$hora_destino = $conn->real_escape_string($_POST['hora_destino']);

$sql = "INSERT INTO viagens (rotas_id, motorista_id, cobrador_id, horario_partida, horario_chegada) 
        VALUES ($viatura_id, $motorista_id, $cobrador_id, '$hora_partida', '$hora_destino')";

        

if ($conn->query($sql) === TRUE) {
    echo "Viagem registrada com sucesso!";
} else {
    echo "Erro ao registrar viagem: " . $conn->error;
}

$conn->close();
?>
