<?php
require_once 'db.php';

$query = "SELECT r.id, r.partida, r.destino, p.nome AS paragem, p.ordem 
          FROM rotas r 
          LEFT JOIN paragens p ON r.id = p.rota_id 
          ORDER BY r.id, p.ordem";
$result = $mysqli->query($query);

$rotas = array();
while ($row = $result->fetch_assoc()) {
    $rota_id = $row['id'];
    if (!isset($rotas[$rota_id])) {
        $rotas[$rota_id] = array(
'partida' => $row['partida'],
'destino' => $row['destino'],
'paragens' => array()
        );
    }
    if ($row['paragem']) {
        $rotas[$rota_id]['paragens'][] = $row['paragem'];
    }
}

echo json_encode($rotas);

$mysqli->close();
?>
