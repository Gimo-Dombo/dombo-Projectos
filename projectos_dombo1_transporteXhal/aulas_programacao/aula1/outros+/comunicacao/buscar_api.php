<?php
header('Content-Type: application/json');
session_start();
include __DIR__ . '/../php/conexao.php';

// Verifica se o usuário está autenticado (opcional)
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['error' => 'Usuário não autenticado']);
    exit();
}

// Pega o valor da busca
$valor_busca = $_GET['valor'] ?? '';

if (!$valor_busca) {
    echo json_encode(['error' => 'Nenhum valor fornecido']);
    exit();
}

// Previne SQL injection
$valor_busca = $mysqli->real_escape_string($valor_busca);

// Executa a busca
$sql = "SELECT id, nome, email FROM usuarios WHERE nome LIKE '%$valor_busca%'";
$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    $dados = [];
    while ($row = $result->fetch_assoc()) {
        $dados[] = $row;
    }
    echo json_encode(['success' => true, 'data' => $dados]);
} else {
    echo json_encode(['error' => 'Nenhum resultado encontrado']);
}

$mysqli->close();
