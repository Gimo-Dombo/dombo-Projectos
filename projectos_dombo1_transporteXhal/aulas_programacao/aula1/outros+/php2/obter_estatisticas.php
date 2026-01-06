<?php
//include 'php/conexao.php';
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

$dados = [];

// Total de pedidos do dia
$res = $mysqli->query("SELECT COUNT(*) AS total FROM pedidos WHERE DATE(hora) = CURDATE()");
$dados['pedidos'] = $res->fetch_assoc()['total'] ?? 0;

// Receita total do dia
$res = $mysqli->query("SELECT SUM(valor_total) AS receita FROM pedidos WHERE DATE(hora) = CURDATE()");
$dados['receita'] = $res->fetch_assoc()['receita'] ?? 0;

// Total de clientes (distintos) do dia
$res = $mysqli->query("SELECT COUNT(DISTINCT nome_cliente) AS clientes FROM pedidos WHERE DATE(hora) = CURDATE()");
$dados['clientes'] = $res->fetch_assoc()['clientes'] ?? 0;

echo json_encode($dados);
?>
