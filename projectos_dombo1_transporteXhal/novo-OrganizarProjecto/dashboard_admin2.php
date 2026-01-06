<?php
session_start();
include 'database.php';

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit();
}

$_SESSION['nome'] = $_SESSION['nome'] ?? 'Proprietário Exemplo';
$_SESSION['foto_perfil'] = $_SESSION['foto_perfil'] ?? 'imagens/al-elmes-Ri7fRm0PRCc-unsplash.jpg';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login22.php');
    exit();
}

$conn = new mysqli("localhost", "root", "", "transporte");
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

function getCount($conn, $query) {
    $result = $conn->query($query);
    return $result->fetch_assoc()['total'] ?? 0;
}

$num_usuarios = getCount($conn, "SELECT COUNT(*) AS total FROM usuarios");
$num_veiculos = getCount($conn, "SELECT COUNT(*) AS total FROM viaturas");
$num_veiculos_rotas = getCount($conn, "SELECT COUNT(DISTINCT viatura_id) AS total FROM motoristas WHERE rota_id IS NOT NULL");
$num_motoristas_cobradores = getCount($conn, "SELECT COUNT(*) AS total FROM usuarios WHERE tipo_usuario IN ('motorista', 'cobrador')");

$data_query = $conn->query("SELECT tipo_usuario, COUNT(*) AS total FROM usuarios GROUP BY tipo_usuario");
$data = [];
while ($row = $data_query->fetch_assoc()) {
    $data[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proprietário Dashboard</title>
    <link rel="stylesheet" href="estilo126.css">
    <link rel="stylesheet" href="utilizadores_cadastrados.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header class="top-bar">
        <h1>Proprietário Dashboard</h1>
        <div class="user-info">
            <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" class="profile-img-small">
            <span>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?></span>
            <a href="?logout=true">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <main class="content">
            <h2>Relatórios de Utilizadores</h2>
            <canvas id="relatorioUsuarios"></canvas>
            <script>
                const data = <?php echo json_encode($data); ?>;
                const categorias = data.map(item => item.tipo_usuario);
                const totais = data.map(item => item.total);

                new Chart(document.getElementById('relatorioUsuarios'), {
                    type: 'bar',
                    data: {
                        labels: categorias,
                        datasets: [{
                            label: 'Número de Utilizadores',
                            data: totais,
                            backgroundColor: ['#ff6384', '#36a2eb', '#ffcd56', '#4bc0c0'],
                            borderColor: '#fff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        }
                    }
                });
            </script>
        </main>
    </div>
</body>
</html>
