<?php
include __DIR__ . '/../php/conexao.php'; // Ajuste o caminho conforme seu projeto

header('Content-Type: application/json');

$sql = "SELECT id, nome_produto, categoria, quantidade, alerta_minimo, unidade FROM estoque"; // Ajuste conforme sua tabela
$result = $mysqli->query($sql);

$ingredientes = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Pode calcular se está em alerta aqui e adicionar ao array, se quiser
        $row['alerta'] = ($row['quantidade'] <= $row['alerta_minimo']);
        $ingredientes[] = $row;
    }
}

echo json_encode($ingredientes);
