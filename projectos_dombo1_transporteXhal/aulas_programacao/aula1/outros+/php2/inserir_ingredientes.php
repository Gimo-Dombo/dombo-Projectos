<?php
include __DIR__ . '/../php/conexao.php';

$prato_id = $_POST['prato_id'] ?? null;
$categoria = $_POST['categoria'] ?? '';
$ingredientes = $_POST['ingrediente_id'] ?? [];
$quantidades = $_POST['quantidade'] ?? [];

if (!$prato_id || empty($ingredientes) || count($ingredientes) != count($quantidades)) {
    echo "Dados inválidos.";
    exit;
}

// Primeiro: excluir ingredientes antigos desse prato
if ($categoria == 'Lanche/Sanduíche') {
    $mysqli->query("DELETE FROM lanches_personalizados WHERE prato_id = $prato_id");
} else {
    $mysqli->query("DELETE FROM ingredientes_prato WHERE prato_id = $prato_id");
}

// Inserir novos ingredientes
for ($i = 0; $i < count($ingredientes); $i++) {
    $id_ingrediente = intval($ingredientes[$i]);
    $qtd = floatval($quantidades[$i]);

    if ($categoria == 'Lanche/Sanduíche') {
        $sql = "INSERT INTO lanches_personalizados (prato_id, ingrediente_id, quantidade_por_unidade)
                VALUES ($prato_id, $id_ingrediente, $qtd)";
    } else {
        $sql = "INSERT INTO ingredientes_prato (prato_id, ingrediente_id, quantidade_por_panela)
                VALUES ($prato_id, $id_ingrediente, $qtd)";
    }

    $mysqli->query($sql);
}

echo "Ingredientes cadastrados com sucesso!";
?>
