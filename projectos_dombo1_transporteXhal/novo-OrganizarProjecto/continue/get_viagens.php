<?php
require_once 'db.php';

$query = "SELECT v.id, 
                 vi.matricula AS viatura, 
                 u1.nome AS motorista, 
                 u2.nome AS cobrador, 
                 v.horario_partida, 
                 v.horario_chegada, 
                 v.tempo_viagem
          FROM viagens v
          JOIN viaturas vi ON v.viatura_id = vi.id
          JOIN usuarios u1 ON v.motorista_id = u1.id
          JOIN usuarios u2 ON v.cobrador_id = u2.id";

$result = mysqli_query($conn, $query);

$viagens = [];
while ($row = mysqli_fetch_assoc($result)) {
    $viagens[] = $row;
}

echo json_encode($viagens);
?>
