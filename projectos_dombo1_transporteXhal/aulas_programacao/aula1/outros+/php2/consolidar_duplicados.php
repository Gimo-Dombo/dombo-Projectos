<?php
include __DIR__ . '/../php/conexao.php';

// Passo 1: Encontrar nomes duplicados
$sql_duplicados = "SELECT nome_produto FROM estoque GROUP BY nome_produto HAVING COUNT(*) > 1";
$result = mysqli_query($mysqli, $sql_duplicados);

$duplicados = [];

while ($row = mysqli_fetch_assoc($result)) {
    $nome = $row['nome_produto'];

    // Buscar todos os registros com esse nome
    $sql_produtos = "SELECT * FROM estoque WHERE nome_produto = '$nome'";
    $res = mysqli_query($mysqli, $sql_produtos);

    $quantidade_total = 0;
    $primeiro_id = null;
    $outros_ids = [];

    while ($produto = mysqli_fetch_assoc($res)) {
        $quantidade_total += (int)$produto['quantidade'];
        if (!$primeiro_id) {
            $primeiro_id = $produto['id'];
        } else {
            $outros_ids[] = $produto['id'];
        }
    }

    // Atualizar o primeiro registro
    $sql_update = "UPDATE estoque SET quantidade = '$quantidade_total' WHERE id = '$primeiro_id'";
    mysqli_query($mysqli, $sql_update);

    // Apagar os duplicados
    if (!empty($outros_ids)) {
        $ids_str = implode(",", $outros_ids);
        $sql_delete = "DELETE FROM estoque WHERE id IN ($ids_str)";
        mysqli_query($mysqli, $sql_delete);
    }

    $duplicados[] = [
        'nome' => $nome,
        'quantidade_total' => $quantidade_total,
        'removidos' => count($outros_ids)
    ];
}

echo json_encode($duplicados);
?>
