<?php
//require 'protecao.php';
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

date_default_timezone_set('Africa/Maputo');

// Consulta para últimos 12 meses (agrupado por mês)
$res = $mysqli->query("
  SELECT DATE_FORMAT(data_pedido, '%Y-%m') AS mes, SUM(preco) AS total
  FROM pedidos
  WHERE data_pedido >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
  GROUP BY mes
  ORDER BY mes
");

$labels = [];
$valores = [];

while ($row = $res->fetch_assoc()) {
  $labels[] = date('M Y', strtotime($row['mes'] . '-01')); // Ex: Mai 2025
  $valores[] = (float) $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>📊 Receita Mensal</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 20px;
    }
    canvas {
      background: white;
      border: 1px solid #ddd;
      padding: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <h2>📊 Receita dos Últimos 12 Meses</h2>
  <canvas id="graficoMensal" width="700" height="350"></canvas>

  <script>
    const ctx = document.getElementById('graficoMensal').getContext('2d');
    new Chart(ctx, {
      type: 'line', // você pode mudar para 'bar' se preferir barras
      data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
          label: 'Receita Mensal (MZN)',
          data: <?= json_encode($valores) ?>,
          backgroundColor: 'rgba(54, 162, 235, 0.3)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 2,
          fill: true,
          tension: 0.3
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: value => value + ' MZN'
            }
          }
        }
      }
    });
  </script>

  <br><a href="painel_financeiro.php">🔙 Voltar ao Painel</a>

</body>
</html>
