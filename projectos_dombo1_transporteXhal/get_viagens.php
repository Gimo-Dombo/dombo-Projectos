<?php
require_once 'database.php';



$query = "SELECT v.id, vi.matricula AS viatura, u.nome AS tipo_usuario = 'motorista', u.nome AS tipo_usuario = 'cobrador', v.horario_partida, v.horario_destino, v.tempo_viagem
          FROM viagens v
          JOIN viaturas vi ON v.viatura_id = vi.id
          JOIN usuarios u ON v.tipo_usuario = u.id
          JOIN usuarios u ON v.tipo_usuario = u.id";
$result = $conn->query($query);

$viagens = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $viagens[] = $row;
    }
}

echo json_encode($viagens);

$conn->close();
?>

