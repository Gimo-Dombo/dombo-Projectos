<?php

include("bancoDadosConect.php");


$data = json_decode(file_get_contents('php://input'), true);
$ids = implode(',', $data['ids']);

$sql = 'SELECT * FROM produtos WHERE id IN ($ids)';
$result = $conexao->query($sql);

$produtosSelecionados = [];

if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $produtosSelecionados[] = $row;
    }
}
echo 
json_encode($produtosSelecionados);




?>