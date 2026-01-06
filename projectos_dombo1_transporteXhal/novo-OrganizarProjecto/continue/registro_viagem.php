<?php
require_once 'db.php';

$viatura_id = $_POST['viatura_id'];
$motorista_id = $_POST['motorista_id'];
$cobrador_id = $_POST['cobrador_id'];
$horario_partida = $_POST['horario_partida'];
$horario_chegada = $_POST['horario_chegada'];
$tempo_viagem = $_POST['tempo_viagem'];

$query = "INSERT INTO viagens (viatura_id, motorista_id, cobrador_id, horario_partida, horario_chegada, tempo_viagem) 
          VALUES ('$viatura_id', '$motorista_id', '$cobrador_id', '$horario_partida', '$horario_chegada', '$tempo_viagem')";
$result = mysqli_query($conn, $query);

if ($result) {
    echo "Viagem registrada com sucesso!";
} else {
    echo "Erro ao registrar viagem!";
}
?>
