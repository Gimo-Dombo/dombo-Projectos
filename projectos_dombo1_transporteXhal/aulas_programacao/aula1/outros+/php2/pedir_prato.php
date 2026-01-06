<?php
// pedir_prato.php

include __DIR__ . '/../php/conexao.php';

// Verificar se os dados foram enviados corretamente
if (!isset($_POST['prato_id']) || !isset($_POST['quantidade_pedida'])) {
    exit("Erro: Dados não recebidos.");
}

$prato_id = (int) $_POST['prato_id'];
$quantidade_pedida = (int) $_POST['quantidade_pedida'];

if ($prato_id <= 0 || $quantidade_pedida <= 0) {
    exit("Erro: Dados inválidos.");
}

// Buscar panelas disponíveis do prato
$sql = "
    SELECT id, pratos_disponiveis
    FROM panelas
    WHERE prato_id = $prato_id AND pratos_disponiveis > 0
    ORDER BY data_producao ASC
";

$res = $mysqli->query($sql);

if (!$res) {
    exit("Erro na consulta: " . $mysqli->error);
}

$total_disponivel = 0;
$panelas = [];

while ($row = $res->fetch_assoc()) {
    $panelas[] = $row;
    $total_disponivel += $row['pratos_disponiveis'];
}

if ($total_disponivel < $quantidade_pedida) {
    exit("Não há pratos suficientes disponíveis.");
}

// Subtrair os pratos dos registros
$restante = $quantidade_pedida;

foreach ($panelas as $panela) {
    if ($restante <= 0) break;

    $id = (int)$panela['id'];
    $disponivel = (int)$panela['pratos_disponiveis'];

    $subtrair = min($restante, $disponivel);

    $update = "UPDATE panelas SET pratos_disponiveis = pratos_disponiveis - $subtrair WHERE id = $id";
    $mysqli->query($update);

    $restante -= $subtrair;
}

echo "Prato(s) servido(s) com sucesso.";
?>
