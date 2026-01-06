<?php
require_once 'database.php';

$query = "SELECT r.id, r.ponto_partida, r.Ponto_destino, p.localizacao AS nome_paragem, p.ordem 
          FROM rota r 
          LEFT JOIN paragens p ON r.id = p.rota_id 
          ORDER BY r.id, p.ordem";
$result = $conn->query($query);

$rotas = array();
while ($row = $result->fetch_assoc()) {
    $rota_id = $row['id'];
    if (!isset($rotas[$rota_id])) {
        $rotas[$rota_id] = array(
'partida' => $row['ponto_partida'],
'destino' => $row['ponto_destino'],
'paragens' => array()
        );
    }
    if ($row['paragem']) {
        $rotas[$rota_id]['paragens'][] = $row['nome_paragem'];
    }
}

echo json_encode($rotas);

$conn->close();
?>
