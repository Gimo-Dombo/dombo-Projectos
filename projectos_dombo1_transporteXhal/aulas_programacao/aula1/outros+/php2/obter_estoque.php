<?php
header('Content-Type: application/json');
include __DIR__ . '/../php/conexao.php';

$sql = "SELECT id, nome_produto, quantidade, unidade,categoria, alerta_minimo FROM estoque ORDER BY nome_produto ASC";
$result = $mysqli->query($sql);

$estoque = [];

while ($row = $result->fetch_assoc()) {
    $estoque[] = [
        'id' => $row['id'],
        'nome_produto' => $row['nome_produto'],
        'quantidade' => $row['quantidade'],
        'unidade' => $row['unidade'],
        'categoria' => $row['categoria'],
        'alerta_minimo' => $row['alerta_minimo'],
        'status' => ($row['quantidade'] <= $row['alerta_minimo']) ? 'baixo' : 'ok'
    ];
}

echo json_encode($estoque);
$mysqli->close();
?>
