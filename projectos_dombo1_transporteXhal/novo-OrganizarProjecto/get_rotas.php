<?php
require_once 'database.php';

header('Content-Type: application/json');

try {
    // Consulta para buscar as rotas
    $query = "SELECT id, nome_rota, ponto_partida, ponto_destino FROM rota";
    $result = $conn->query($query);

    $rotas = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $rotas[] = $row;
        }
    }

    // Retornando as rotas em formato JSON
    echo json_encode($rotas);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Erro ao buscar rotas."]);
}

// Fechar a conexão com o banco de dados
$conn->close();
?>
