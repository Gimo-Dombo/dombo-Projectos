<?php
//require 'protecao.php';
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

date_default_timezone_set('Africa/Maputo');

$dataHoje = date('Y-m-d');
$mesAtual = date('Y-m');
$anoAtual = date('Y');

// Total do dia
$res_dia = $mysqli->query("
  SELECT SUM(preco) AS total_dia FROM pedidos
  WHERE data_pedido = '$dataHoje'
");
$total_dia = $res_dia->fetch_assoc()['total_dia'] ?? 0;

// Total do mês
$res_mes = $mysqli->query("
  SELECT SUM(preco) AS total_mes FROM pedidos
  WHERE DATE_FORMAT(data_pedido, '%Y-%m') = '$mesAtual'
");
$total_mes = $res_mes->fetch_assoc()['total_mes'] ?? 0;

// Total do ano
$res_ano = $mysqli->query("
  SELECT SUM(preco) AS total_ano FROM pedidos
  WHERE YEAR(data_pedido) = '$anoAtual'
");
$total_ano = $res_ano->fetch_assoc()['total_ano'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>💰 Painel Financeiro</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 20px;
    }
    .box {
      background: white;
      padding: 20px;
      margin-bottom: 15px;
      border-left: 5px solid #28a745;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .valor {
      font-size: 30px;
      color: #28a745;
    }
  </style>
</head>
<body>

  <h2>📊 Painel Financeiro</h2>

  <div class="box">
    <strong>Vendas do Dia (<?= $dataHoje ?>):</strong><br>
    <span class="valor"><?= number_format($total_dia, 2) ?> MZN</span>
  </div>

  <div class="box">
    <strong>Vendas do Mês (<?= date('F Y') ?>):</strong><br>
    <span class="valor"><?= number_format($total_mes, 2) ?> MZN</span>
  </div>

  <div class="box">
    <strong>Vendas do Ano (<?= $anoAtual ?>):</strong><br>
    <span class="valor"><?= number_format($total_ano, 2) ?> MZN</span>
  </div>

  <a href="gerente_dashboard.php">🔙 Voltar ao Painel do Gerente</a>

</body>
</html>
