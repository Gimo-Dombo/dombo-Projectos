<?php
//require 'protecao.php';
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php
// Receita por mês
$res1 = $mysqli->query("
  SELECT DATE_FORMAT(data_pedido, '%Y-%m') AS mes, SUM(preco) AS total
  FROM pedidos GROUP BY mes ORDER BY mes
");
$receita_mensal = [];
while ($row = $res1->fetch_assoc()) {
    $receita_mensal[$row['mes']] = $row['total'];
}

// Pedidos por categoria
$res2 = $mysqli->query("
  SELECT prato, COUNT(*) AS total
  FROM pedidos GROUP BY prato
");
$pedidos_categoria = [];
while ($row = $res2->fetch_assoc()) {
    $pedidos_categoria[$row['prato']] = $row['total'];
}

// Estoque atual
$res3 = $mysqli->query("SELECT nome_produto, quantidade FROM estoque");
$estoque = [];
while ($row = $res3->fetch_assoc()) {
    $estoque[$row['nome_produto']] = $row['quantidade'];
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>📊 Gráficos - Dashboard Restaurante</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <h2>📊 Receita Total por Mês</h2>
  <canvas id="graficoReceita" width="400" height="200"></canvas>

  <h2>📈 Pedidos por Categoria</h2>
  <canvas id="graficoCategoria" width="400" height="200"></canvas>

  <h2>📦 Estoque Atual</h2>
  <canvas id="graficoEstoque" width="400" height="200"></canvas>

  <script>
    // Receita Mensal
    const ctx1 = document.getElementById('graficoReceita').getContext('2d');
    new Chart(ctx1, {
      type: 'line',
      data: {
        labels: <?= json_encode(array_keys($receita_mensal)) ?>,
        datasets: [{
          label: 'Receita (MZN)',
          data: <?= json_encode(array_values($receita_mensal)) ?>,
          backgroundColor: 'rgba(0, 123, 255, 0.2)',
          borderColor: 'rgba(0, 123, 255, 1)',
          borderWidth: 2
        }]
      }
    });

    // Pedidos por Categoria
    const ctx2 = document.getElementById('graficoCategoria').getContext('2d');
    new Chart(ctx2, {
      type: 'bar',
      data: {
        labels: <?= json_encode(array_keys($pedidos_categoria)) ?>,
        datasets: [{
          label: 'Pedidos',
          data: <?= json_encode(array_values($pedidos_categoria)) ?>,
          backgroundColor: 'rgba(40, 167, 69, 0.5)',
          borderColor: 'rgba(40, 167, 69, 1)',
          borderWidth: 1
        }]
      }
    });

    // Estoque
    const ctx3 = document.getElementById('graficoEstoque').getContext('2d');
    new Chart(ctx3, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode(array_keys($estoque)) ?>,
        datasets: [{
          label: 'Quantidade',
          data: <?= json_encode(array_values($estoque)) ?>,
          backgroundColor: [
            '#ff6384', '#36a2eb', '#ffcd56', '#4bc0c0', '#9966ff', '#ff9f40'
          ]
        }]
      }
    });
  </script>
</body>
</html>
