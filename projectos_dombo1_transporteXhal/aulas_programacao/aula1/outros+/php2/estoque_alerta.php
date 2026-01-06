<?php
header('Content-Type: application/json');
include __DIR__ . '/../php/conexao.php';

$sql = "SELECT id, nome_produto, quantidade, unidade, alerta_minimo 
        FROM estoque 
        WHERE quantidade <= alerta_minimo 
        ORDER BY nome_produto ASC";

$result = $mysqli->query($sql);

$alertas = [];

while ($row = $result->fetch_assoc()) {
    $alertas[] = [
        'id' => $row['id'],
        'nome_produto' => $row['nome_produto'],
        'quantidade' => $row['quantidade'],
        'unidade' => $row['unidade'],
        'alerta_minimo' => $row['alerta_minimo'],
        'status' => 'baixo'
    ];
}

echo json_encode($alertas);
$mysqli->close();
?>
