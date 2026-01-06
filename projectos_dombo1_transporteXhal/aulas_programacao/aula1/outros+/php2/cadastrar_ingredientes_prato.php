<?php
include __DIR__ . '/../php/conexao.php';

header('Content-Type: application/json');

$prato_id = $_POST['prato_id'] ?? null;
$ingrediente_id = $_POST['ingrediente_id'] ?? null;
$quantidade_por_panela = $_POST['quantidade_por_panela'] ?? null;

if (!$prato_id || !$ingrediente_id || !$quantidade_por_panela) {
    echo json_encode(['error' => 'Dados incompletos']);
    exit;
}

$prato_id = intval($prato_id);
$ingrediente_id = intval($ingrediente_id);
$quantidade_por_panela = floatval($quantidade_por_panela);

// Verifique se já existe para evitar duplicatas, opcional
$sql_check = "SELECT * FROM ingredientes_prato WHERE prato_id = $prato_id AND ingrediente_id = $ingrediente_id";
$res = $mysqli->query($sql_check);
if ($res && $res->num_rows > 0) {
    // Atualiza a quantidade, se preferir
    $sql_update = "UPDATE ingredientes_prato SET quantidade_por_panela = $quantidade_por_panela WHERE prato_id = $prato_id AND ingrediente_id = $ingrediente_id";
    if ($mysqli->query($sql_update)) {
        echo json_encode(['success' => 'Quantidade atualizada']);
    } else {
        echo json_encode(['error' => 'Erro ao atualizar: ' . $mysqli->error]);
    }
    exit;
}

// Insere novo registro
$sql = "INSERT INTO ingredientes_prato (prato_id, ingrediente_id, quantidade_por_panela) VALUES ($prato_id, $ingrediente_id, $quantidade_por_panela)";
if ($mysqli->query($sql)) {
    echo json_encode(['success' => 'Ingrediente adicionado ao prato']);
} else {
    echo json_encode(['error' => 'Erro ao adicionar ingrediente: ' . $mysqli->error]);
}
?>
