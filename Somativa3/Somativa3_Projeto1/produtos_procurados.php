<?php

include("bancoDadosConect.php");

$sql = "INSERT INTO produtos (procurados) VALUES ('$quantidade')
ON DUPLICATE KEY UPDATE total_quantidade = total_quantidade + '$quantidade'";
$conexao->query($sql);

$sql = "SELECT * FROM produtos ORDER BY procurados  DESC LIMIT 10";
$result = $conexao->query($sql);

$produtosProcurados = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $produtosProcurados[] = $row;
    }
}

echo 
json_encode($produtosProcurados);




?>