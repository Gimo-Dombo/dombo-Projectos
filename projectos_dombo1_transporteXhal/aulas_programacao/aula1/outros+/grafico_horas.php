<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['patrao', 'gerente']);

$dados = [];
$labels = [];

$res = $mysqli->query("
    SELECT DATE(data) as dia, 
           SUM(TIMESTAMPDIFF(MINUTE, hora_entrada, hora_saida))/60 AS horas
    FROM presencas
    WHERE hora_entrada IS NOT NULL AND hora_saida IS NOT NULL
    GROUP BY dia ORDER BY dia ASC LIMIT 7
");

while ($row = $res->fetch_assoc()) {
    $labels[] = date('d/m', strtotime($row['dia']));
    $dados[] = round($row['horas'], 2);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gráfico de Horas Trabalhadas</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h2>Horas Trabalhadas nos Últimos 7 Dias</h2>
    <canvas id="graficoHoras" width="600" height="300"></canvas>
    <script>
        const ctx = document.getElementById('graficoHoras').getContext('2d');
        const grafico = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Horas Trabalhadas',
                    data: <?= json_encode($dados) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)'
                }]
            },
            options: {
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Horas' } }
                }
            }
        });
    </script>
</body>
</html>
