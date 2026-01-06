<?php
require __DIR__ . '/../../../php/conexao.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

try {
    $stmt = $mysqli->prepare("
        SELECT id, nome, preco 
        FROM cardapio_dia 
        WHERE disponivel = 1 AND ativo = 1
        ORDER BY nome
    ");
    
    if (!$stmt) {
        throw new Exception('Erro ao preparar consulta: ' . $mysqli->error);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $itens = [];
    while ($row = $result->fetch_assoc()) {
        $itens[] = [
            'id' => (int)$row['id'],
            'nome' => htmlspecialchars($row['nome']),
            'preco' => (float)$row['preco']
        ];
    }
    
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'data' => $itens
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>