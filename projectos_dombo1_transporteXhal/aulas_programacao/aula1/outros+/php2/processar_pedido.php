<?php
include __DIR__ . '/../php/conexao.php';
header('Content-Type: application/json');

$prato_id = $_POST['prato_id'] ?? null;
$quantidade_pratos = intval($_POST['quantidade'] ?? 0);

if (!$prato_id || $quantidade_pratos <= 0) {
    echo json_encode(["error" => "Dados inválidos para processar o pedido."]);
    exit;
}

// 1. Obter categoria do prato
$sql = "SELECT categoria FROM pratos WHERE id = $prato_id LIMIT 1";
$result = $mysqli->query($sql);
if (!$result || $result->num_rows == 0) {
    echo json_encode(["error" => "Prato não encontrado."]);
    exit;
}
$row = $result->fetch_assoc();
$categoria = $row['categoria'];

$ingredientes_utilizados = [];
$erro = false;

if ($categoria == "Lanche/Sanduíche") {
    // 2. Buscar ingredientes personalizados por unidade
    $sql = "SELECT ingrediente_id, quantidade_por_unidade FROM lanches_personalizados WHERE prato_id = $prato_id";
    $result = $mysqli->query($sql);

    while ($row = $result->fetch_assoc()) {
        $ingrediente_id = $row['ingrediente_id'];
        $quantidade_total = $row['quantidade_por_unidade'] * $quantidade_pratos;

        // Verificar se há quantidade suficiente no estoque
        $check = $mysqli->query("SELECT quantidade FROM estoque WHERE id = $ingrediente_id");
        $disp = $check->fetch_assoc()['quantidade'] ?? 0;
        if ($disp < $quantidade_total) {
            $erro = true;
            break;
        }

        // Atualizar estoque
        $mysqli->query("UPDATE estoque SET quantidade = quantidade - $quantidade_total WHERE id = $ingrediente_id");
        $ingredientes_utilizados[] = ["ingrediente_id" => $ingrediente_id, "usado" => $quantidade_total];
    }

} else {
    // 3. Lógica baseada em panelas (1 panela = 6 pratos)
    $panelas = ceil($quantidade_pratos / 6);
    $sql = "SELECT ingrediente_id, quantidade_por_panela FROM ingredientes_prato WHERE prato_id = $prato_id";
    $result = $mysqli->query($sql);

    while ($row = $result->fetch_assoc()) {
        $ingrediente_id = $row['ingrediente_id'];
        $quantidade_total = $row['quantidade_por_panela'] * $panelas;

        // Verificar se há quantidade suficiente
        $check = $mysqli->query("SELECT quantidade FROM estoque WHERE id = $ingrediente_id");
        $disp = $check->fetch_assoc()['quantidade'] ?? 0;
        if ($disp < $quantidade_total) {
            $erro = true;
            break;
        }

        // Atualizar estoque
        $mysqli->query("UPDATE estoque SET quantidade = quantidade - $quantidade_total WHERE id = $ingrediente_id");
        $ingredientes_utilizados[] = ["ingrediente_id" => $ingrediente_id, "usado" => $quantidade_total];
    }
}

if ($erro) {
    echo json_encode(["error" => "Estoque insuficiente para um ou mais ingredientes."]);
} else {
    echo json_encode([
        "success" => "Pedido processado com sucesso!",
        "ingredientes_utilizados" => $ingredientes_utilizados
    ]);
}
?>
