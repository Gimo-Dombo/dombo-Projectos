<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

$result = $mysqli->query("SELECT nome_cliente, item, data_pedido, estado, TIME_FORMAT(hora, '%H:%i') as hora FROM pedidos ORDER BY hora DESC LIMIT 5");

$pedidos = [];

while ($row = $result->fetch_assoc()) {
    $pedidos[] = $row;
}

echo json_encode($pedidos);
?>
