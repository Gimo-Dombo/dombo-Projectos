<?php
// ----------------------------
// API: buscar.php
// ----------------------------
header('Content-Type: application/json');
include __DIR__ . '/../php/conexao.php';
session_start();

// Verifica se o usuário está autenticado
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['error' => 'Usuário não autenticado']);
    exit();
}

// Obtém e valida o valor da busca
$valor_busca = $_GET['valor'] ?? '';
$valor_busca = trim($valor_busca);

if (empty($valor_busca)) {
    echo json_encode(['error' => 'Nenhum valor fornecido']);
    exit();
}

// Escapa o valor para evitar SQL injection
$valor_busca = $mysqli->real_escape_string($valor_busca);

// Executa a consulta
$sql = "SELECT id, nome, email FROM usuarios WHERE nome LIKE '%$valor_busca%'";
$result = $mysqli->query($sql);

// Retorna os dados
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
exit(); // Encerra o script para não exibir HTML
?>
