<?php
require_once 'database.php';

// Configurar cabeçalho para JSON
header('Content-Type: application/json');

// Consulta para selecionar viaturas
$query = "SELECT id, matricula, tipo_veiculo FROM viaturas"; // Certifique-se de que o nome da tabela está correto
$result = $conn->query($query);

// Verificar se a consulta foi executada com sucesso
if (!$result) {
    echo json_encode(['error' => 'Erro ao executar a consulta: ' . $conn->error]);
    $conn->close();
    exit;
}

// Construir a lista de viaturas
$viaturas = [];
while ($row = $result->fetch_assoc()) {
    $viaturas[] = $row;
}

// Retornar os dados em formato JSON
echo json_encode($viaturas);

// Fechar a conexão com o banco de dados
$conn->close();
?>
