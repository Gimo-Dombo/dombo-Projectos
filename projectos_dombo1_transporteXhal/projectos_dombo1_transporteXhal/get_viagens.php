<?php
require_once 'Database.php';

$db = new Database();
$conn = $db->getConnection();

$query = "SELECT v.id, vi.matricula AS viatura, m.nome AS motorista, c.nome AS cobrador, v.hora_partida, v.hora_destino, v.tempo_viagem
          FROM viagens v
          JOIN viaturas vi ON v.viatura_id = vi.id
          JOIN motoristas m ON v.motorista_id = m.id
          JOIN cobradores c ON v.cobrador_id = c.id";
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

