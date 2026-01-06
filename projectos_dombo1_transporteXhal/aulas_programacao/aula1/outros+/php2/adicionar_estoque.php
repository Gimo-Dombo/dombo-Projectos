<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

$nome = $_POST['nome'];
$quantidade = $_POST['quantidade'];
$unidade = $_POST['unidade'];
$alerta_minimo = $_POST['alerta_minimo'];

$mysqli->query("INSERT INTO estoque (nome_produto, quantidade, unidade, alerta_minimo) 
VALUES ('$nome', '$quantidade', '$unidade', '$alerta_minimo')");

echo "Produto adicionado ao estoque.";
?>
