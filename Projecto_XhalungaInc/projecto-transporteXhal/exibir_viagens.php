<?php
require_once 'database.php';

$query = "SELECT v.id, v.hora_partida, v.hora_chegada, r.partida, r.destino, 
                 TIMESTAMPDIFF(SECOND, v.hora_partida, v.hora_chegada) AS tempo_viagem,
                 pv.nome, pv.hora_paragem, pv.tempo_paragem, pv.embarques, pv.desembarques
          FROM viagens v
          JOIN rotas r ON v.rota_id = r.id
          LEFT JOIN paragens_viagem pv ON v.id = pv.viagem_id
          ORDER BY v.id, pv.hora_paragem";
$result = $conn->query($query);

$viagens = array();
while ($row = $result->fetch_assoc()) {
    $viagem_id = $row['id'];
    if (!isset($viagens[$viagem_id])) {
        $viagens[$viagem_id] = array(
'id' => $viagem_id,
'partida' => $row['partida'],
'destino' => $row['destino'],
'hora_partida' => $row['hora_partida'],
'hora_chegada' => $row['hora_chegada'],
'tempo_viagem' => $row['tempo_viagem'],
'paragens' => array()
        );
    }
    if ($row['nome']) {
        $viagens[$viagem_id]['paragens'][] = array(
'nome' => $row['nome'],
'hora_paragem' => $row['hora_paragem'],
'tempo_paragem' => $row['tempo_paragem'],
'embarques' => $row['embarques'],
'desembarques' => $row['desembarques']
        );
    }
}

echo json_encode(array_values($viagens));

$conn->close();
?>

