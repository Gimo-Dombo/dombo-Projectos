<?php
header('Content-Type: application/json');
include "../../php/conexao.php";

$sql = "SELECT id, nome, categoria, descricao, preco, imagem 
        FROM cardapio_bar 
        UNION
        SELECT id, nome, categoria, descricao, preco, imagem 
        FROM cardapio_dia
        ORDER BY categoria, nome";

$result = mysqli_query($mysqli, $sql);
$itens = [];

while ($row = mysqli_fetch_assoc($result)) {
    $row['imagem'] = base64_encode($row['imagem']);
    $itens[] = $row;
}

echo json_encode($itens);
?>