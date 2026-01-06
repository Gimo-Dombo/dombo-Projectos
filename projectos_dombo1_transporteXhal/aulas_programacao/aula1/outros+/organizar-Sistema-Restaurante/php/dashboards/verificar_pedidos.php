<?php
require __DIR__ . '/../../../php/conexao.php';

header('Content-Type: application/json');

$usuario_id = filter_input(INPUT_GET, 'usuario_id', FILTER_VALIDATE_INT);

if (!$usuario_id || $usuario_id <= 0) {
    echo json_encode(['pedidosPendentes' => 0]);
    exit();
}

try {
    $stmt = $mysqli->prepare("
        SELECT COUNT(*) as pedidosPendentes 
        FROM pedidos 
        WHERE usuario_id = ? AND status = 'pendente'
    ");
    
    if (!$stmt) {
        throw new Exception('Erro ao preparar consulta: ' . $mysqli->error);
    }
    
    $stmt->bind_param('i', $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'pedidosPendentes' => (int)$data['pedidosPendentes']
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'pedidosPendentes' => 0
    ]);
}
?>