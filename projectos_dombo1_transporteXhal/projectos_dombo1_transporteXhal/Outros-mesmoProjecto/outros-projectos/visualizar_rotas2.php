<?php
require_once 'database.php';

// Consulta para obter as rotas e suas paragens
$query = "SELECT r.id, r.ponto_partida, r.ponto_destino, p.localizacao AS nome_paragem, p.ordem 
          FROM rota r 
          LEFT JOIN paragens p ON r.id = p.rota_id 
          ORDER BY r.id, p.ordem";
$result = $conn->query($query);

$rotas = [];
while ($row = $result->fetch_assoc()) {
    $rotaId = $row['id'];

    // Inicializa uma nova rota se ainda não existir no array
    if (!isset($rotas[$rotaId])) {
        $rotas[$rotaId] = [
            'partida' => $row['ponto_partida'],
            'destino' => $row['ponto_destino'],
            'paragens' => []
        ];
    }

    // Adiciona a paragem à rota, se existir
    if (!empty($row['nome_paragem'])) {
        $rotas[$rotaId]['paragens'][] = $row['nome_paragem'];
    }
}

// Retorna as rotas em formato JSON
echo json_encode($rotas);

// Fecha a conexão com o banco de dados
$conn->close();
?>
