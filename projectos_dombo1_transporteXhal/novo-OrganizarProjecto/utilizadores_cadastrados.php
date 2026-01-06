<?php
include 'database.php';
session_start();
  if ($_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit();
}


$sql = "SELECT tipo_usuario, COUNT(*) as total FROM usuarios GROUP BY tipo_usuario";
$result = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios</title>
    <link rel="stylesheet" href="utilizadores_cadastrados.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h1>Relatórios de Utilizadores</h1>
        <canvas id="relatorioUsuarios"></canvas>
    </div>
    <script>
        const data = <?= json_encode($data); ?>;
        const categorias = data.map(item => item.tipo_usuario);
        const totais = data.map(item => item.total);

        new Chart(document.getElementById('relatorioUsuarios'), {
            type: 'pie',
            data: {
                labels: categorias,
                datasets: [{
                    label: 'Tipo de Utilizador',
                    data: totais,
                    backgroundColor: ['#ff6384', '#36a2eb', '#ffcd56', '#4bc0c0']
                }]
            }
        });

        // Adicionando animação ao título
        document.querySelector('h1').addEventListener('mouseover', function() {
            this.style.color = '#36a2eb';
            this.style.transition = 'color 0.5s ease';
        });

        document.querySelector('h1').addEventListener('mouseout', function() {
            this.style.color = '#000';
            this.style.transition = 'color 0.5s ease';
        });
    </script>
</body>
</html>
