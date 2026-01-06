<?php
header('Content-Type: application/json');
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

$cardapio = [];

// Cardápio do Dia
$sql1 = "SELECT nome, preco, categoria FROM cardapio_dia ORDER BY categoria, nome";
$res1 = $mysqli->query($sql1);
while ($row = $res1->fetch_assoc()) {
    $cardapio[] = [
        'nome' => $row['nome'],
        'preco' => $row['preco'],
        'categoria' => $row['categoria']
    ];
}

// Cardápio do Bar
$sql2 = "SELECT nome, preco, categoria FROM cardapio_bar ORDER BY categoria, nome";
$res2 = $mysqli->query($sql2);
while ($row = $res2->fetch_assoc()) {
    $cardapio[] = [
        'nome' => $row['nome'],
        'preco' => $row['preco'],
        'categoria' => $row['categoria']
    ];
}

echo json_encode($cardapio);
$mysqli->close();
?>
