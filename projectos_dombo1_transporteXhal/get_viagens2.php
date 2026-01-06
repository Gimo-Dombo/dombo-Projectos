<?php
require 'db_connection.php';

$sql = "SELECT v.id, vi.matricula AS viatura, u1.nome AS motorista, u2.nome AS cobrador, 
               v.horario_partida, v.horario_chegada, 
               TIMEDIFF(v.horario_chegada, v.horario_partida) AS tempo_viagem
        FROM viagens v
        JOIN viaturas vi ON v.rota_id = vi.id
        JOIN usuarios u1 ON v.motorista_id = u1.id
        JOIN usuarios u2 ON v.cobrador_id = u2.id";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $viagens = [];
    while ($row = $result->fetch_assoc()) {
        $viagens[] = $row;
    }
    echo json_encode($viagens);
} else {
    echo json_encode([]);
}

$conn->close();
?>
