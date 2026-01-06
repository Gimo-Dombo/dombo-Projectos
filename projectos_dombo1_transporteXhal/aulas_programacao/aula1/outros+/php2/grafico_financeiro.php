<?php
//require 'protecao.php';
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php
// Verifica se o usuário está logado    
  /*  if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
} */

date_default_timezone_set('Africa/Maputo');

// Últimos 7 dias
$res = $mysqli->query("
  SELECT DATE(data_pedido) AS dia, SUM(preco) AS total
  FROM pedidos
  WHERE data_pedido >= CURDATE() - INTERVAL 6 DAY
  GROUP BY dia
  ORDER BY dia
");

$labels = [];
$valores = [];

while ($row = $res->fetch_assoc()) {
  $labels[] = date('d M', strtotime($row['dia']));
  $valores[] = (float) $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>📈 Receita - Últimos 7 Dias</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fafafa;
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

  <h2>📈 Receita - Últimos 7 Dias</h2>
  <canvas id="grafico7dias" width="600" height="300"></canvas>

  <script>
    const ctx = document.getElementById('grafico7dias').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
          label: 'Receita (MZN)',
          data: <?= json_encode($valores) ?>,
          backgroundColor: 'rgba(255, 159, 64, 0.7)',
          borderColor: 'rgba(255, 159, 64, 1)',
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return value + ' MZN';
              }
            }
          }
        }
      }
    });
  </script>

  <br><a href="painel_financeiro.php">🔙 Voltar ao Painel Financeiro</a>

</body>
</html>
