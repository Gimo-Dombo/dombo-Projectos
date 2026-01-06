<?php
header('Content-Type: application/json');
include "../../php/conexao.php";

$data = json_decode(file_get_contents('php://input'), true);

// Validação básica
if (empty($data['itens']) || empty($data['cliente']['nome'])) {
    http_response_code(400);
    die(json_encode(['error' => 'Dados incompletos']));
}

// Insere o pedido no banco de dados
$sql = "INSERT INTO pedidos (
    cliente_nome, 
    cliente_telefone, 
    cliente_endereco, 
    observacoes, 
    localizacao_lat, 
    localizacao_lng, 
    distancia_km, 
    status, 
    data_pedido
) VALUES (?, ?, ?, ?, ?, ?, ?, 'pendente', NOW())";

$stmt = mysqli_prepare($mysqli, $sql);
mysqli_stmt_bind_param($stmt, 'ssssdds', 
    $data['cliente']['nome'],
    $data['cliente']['telefone'],
    $data['cliente']['endereco'],
    $data['cliente']['observacoes'],
    $data['localizacao']['lat'],
    $data['localizacao']['lng'],
    $data['distancia']
);

if (mysqli_stmt_execute($stmt)) {
    $pedido_id = mysqli_insert_id($mysqli);
    
    // Insere os itens do pedido
    foreach ($data['itens'] as $item) {
        $sql_item = "INSERT INTO pedido_itens (
            pedido_id, 
            item_id, 
            item_nome, 
            quantidade, 
            preco_unitario
        ) VALUES (?, ?, ?, ?, ?)";
        
        $stmt_item = mysqli_prepare($mysqli, $sql_item);
        mysqli_stmt_bind_param($stmt_item, 'issdd', 
            $pedido_id,
            $item['id'],
            $item['nome'],
            $item['quantidade'],
            $item['preco']
        );
        mysqli_stmt_execute($stmt_item);
    }
    
    echo json_encode(['success' => true, 'numero' => $pedido_id]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao salvar pedido']);
}
?>