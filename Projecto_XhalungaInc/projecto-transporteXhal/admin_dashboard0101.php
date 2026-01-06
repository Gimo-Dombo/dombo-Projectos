<?php

include('db.php'); // Conexão com o banco de dados

// Consultar os dados necessários
$totalUsuarios = $mysqli->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'];
$totalVeiculos = $mysqli->query("SELECT COUNT(*) AS total FROM veiculos")->fetch_assoc()['total'];
$totalMotoristas = $mysqli->query("SELECT COUNT(*) AS total FROM usuarios WHERE tipo='motorista'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="estilo0101.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <header class="top-bar">
        <h1>Dashboard Administrativo</h1>
        <div class="user-info">
            <span>Bem-vindo, Admin</span>
            <a href="logout.php">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <ul>
                <li><a href="#overview">Visão Geral</a></li>
                <li><a href="#usuarios">Usuários</a></li>
                <li><a href="#veiculos">Veículos</a></li>
                <li><a href="#estatisticas">Estatísticas</a></li>
            </ul>
        </aside>
        <main class="content">
            <section id="overview">
                <h2>Visão Geral</h2>
                <div class="stats-container">
                    <div class="stat-box">
                        <h3>Total de Usuários</h3>
                        <p><?php echo $totalUsuarios; ?></p>
                    </div>
                    <div class="stat-box">
                        <h3>Total de Veículos</h3>
                        <p><?php echo $totalVeiculos; ?></p>
                    </div>
                    <div class="stat-box">
                        <h3>Total de Motoristas</h3>
                        <p><?php echo $totalMotoristas; ?></p>
                    </div>
                </div>
            </section>

            <section id="estatisticas">
                <h2>Estatísticas</h2>
                <canvas id="userChart" width="400" height="200"></canvas>
            </section>
        </main>
    </div>

    <script>
        $(document).ready(function () {
            const ctx = document.getElementById('userChart').getContext('2d');
            const userChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Usuários', 'Veículos', 'Motoristas'],
                    datasets: [{
                        label: 'Estatísticas Gerais',
                        data: [<?php echo $totalUsuarios; ?>, <?php echo $totalVeiculos; ?>, <?php echo $totalMotoristas; ?>],
                        backgroundColor: [
                            'rgba(75, 192, 192, 0.2)',
                            'rgba(153, 102, 255, 0.2)',
                            'rgba(255, 159, 64, 0.2)'
                        ],
                        borderColor: [
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>