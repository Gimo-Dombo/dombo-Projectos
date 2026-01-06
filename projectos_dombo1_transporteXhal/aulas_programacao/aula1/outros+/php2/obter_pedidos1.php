<?php
header('Content-Type: application/json');
include __DIR__ . '/../php/conexao.php';

$sql = "SELECT nome_cliente, item, estado, DATE_FORMAT(data_pedido, '%H:%i') as data_pedido 
        FROM pedidos 
        ORDER BY data_pedido DESC 
        LIMIT 10";
$result = $mysqli->query($sql);

$pedidos = [];
while ($row = $result->fetch_assoc()) {
    $pedidos[] = $row;
}

echo json_encode($pedidos);
$mysqli->close();
?>
