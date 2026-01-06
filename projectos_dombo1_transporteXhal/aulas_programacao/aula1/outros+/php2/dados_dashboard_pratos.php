<?php
include __DIR__ . '/../php/conexao.php';

$pratos = [];
$prato_sql = "SELECT * FROM cardapio_dia";
$res_pratos = $mysqli->query($prato_sql);

while ($prato = $res_pratos->fetch_assoc()) {
    $id_prato = $prato['id'];
    $prato['ingredientes'] = [];

    $sql_ingr = "SELECT e.nome_produto, e.categoria, i.quantidade_por_panela AS quantidade 
                 FROM ingredientes_prato i 
                 JOIN estoque e ON i.ingrediente_id = e.id 
                 WHERE i.prato_id = $id_prato";
    $res_ingr = $mysqli->query($sql_ingr);
    while ($ing = $res_ingr->fetch_assoc()) {
        $prato['ingredientes'][] = $ing;
    }

    $pratos[] = $prato;
}

echo json_encode($pratos);
?>
