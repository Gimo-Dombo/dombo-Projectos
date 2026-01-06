<?php
require 'database.php';

$estado = $_GET['estado'] ?? 'todos';

$sql = "SELECT * FROM viaturas";
if ($estado !== 'todos') {
    $sql .= " WHERE estado = '$estado'";
}
$result = $conn->query($sql);

$viaturas = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $viaturas[] = $row;
    }
}

foreach ($viaturas as &$viatura) {
    $sql = "SELECT * FROM viagens"; // WHERE viatura_id = " . $viatura['id'] . " ORDER BY partida DESC";
    $result = $conn->query($sql);

    $viatura['viagens'] = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($row['chegada']) {
                $row['tempo_viagem'] = calcularTempoViagem($row['partida'], $row['chegada']);
            } else {
                $row['tempo_viagem'] = 'Em andamento';
            }
            $viatura['viagens'][] = $row;
        }
    }
}

echo json_encode($viaturas);

$conn->close();

function calcularTempoViagem($partida, $chegada) {
    $partida = new DateTime($partida);
    $chegada = new DateTime($chegada);
    $intervalo = $partida->diff($chegada);
    return $intervalo->format('%H:%I:%S');
}
?>