<?php
include 'database.php'; // Certifique-se de que o arquivo db.php está configurado corretamente

// Validar a conexão com o banco de dados
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao conectar ao banco de dados: ' . $mysqli->connect_error]);
    exit();
}

// Consultar as rotas
$query = "SELECT id, nome_rota, ponto_partida, ponto_destino FROM rota";
$result = $conn->query($query);

if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao executar a consulta: ' . $conn->error]);
    exit();
}

// Extrair os resultados
$rotas = [];
while ($row = $result->fetch_assoc()) {
    $rotas[] = $row;
}

// Retornar as rotas como JSON
header('Content-Type: application/json');
echo json_encode($rotas);
?>
