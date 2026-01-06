<?php
session_start();
include 'database.php'; // Inclua o arquivo de conexão com o banco de dados



// Simulação para fins de teste (substitua pelos valores reais do banco de dados).
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit();
}

// Mock de dados do usuário (substituir pelos valores reais do banco de dados).
$_SESSION['nome'] = $_SESSION['nome'] ?? 'Proprietário Exemplo';
$_SESSION['foto_perfil'] = $_SESSION['foto_perfil'] ?? 'imagens/al-elmes-Ri7fRm0PRCc-unsplash.jpg'; // Caminho da foto padrão.

// Código de logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login22.php');
    exit();
}

// Código para upload da foto de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["foto_perfil"]["name"]);
    if (move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $target_file)) {
        $_SESSION['foto_perfil'] = $target_file;
    } else {
        echo "Erro ao fazer upload da imagem.";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login22.php');
    exit();
}

$conn = new mysqli("localhost", "root", "230213jd", "transporte");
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

// Fecha a conexão
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proprietário Dashboard</title>
    <link rel="stylesheet" href="estilo1299.css">
    <link rel="stylesheet" href="utilizadores_cadastrados.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .dashboard-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }
        .stat-box {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            width: 200px;
        }
        .dashboard-info {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }
        .info-box {
            flex: 1 1 calc(25% - 20px);
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .user-info img{
    border-radius: 50%;
}
    </style>
</head>
<body>
    <header class="top-bar">
        <h1> Xhalunga Inc.</h1>
        <div class="user-info">
            <!-- Foto de perfil -->
            <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" class="profile-img-small">
            <span>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?></span>
            <a href="?logout=true">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <ul>
                <li><a href="proprietario_dashboardExp.php">Visão Geral</a></li>
                <li><a href="painel_administrativo2.html"> Painel Administrativo </a></li>
                <li><a href="admin_usuarios.php">Administrar Utilizadores </a></li>
                <li><a href="manage_vehicles.php">Administrar Veiculos </a></li>
                <li><a href="api_rota2.html">API de Rotas</a></li>
                <li><a href="relatorio_fatura4.php"> Relatorio de Faturamento </a></li>
                <li><a href="admin_visualizar.php"> Visualizar  </a></li>
                <li><a href="proprietario_dashboardExp.php"> Minhas Tarefas e Viaturas </a></li>
                <li><a href="listar_notificacoes.php"> Notificacoes </a></li>
                <li><a href="adminFinalizar.php">Finalizar o Cadastro</a></li>
                <li><a href="admin_perfil.php"> Meu Perfil </a></li>
                <li><a href="admin_rotas.php"> Visualizar Rotas </a></li>
            </ul>
        </aside>
        <main class="content">
            <h2>Bem-vindo Administrador </h2>

            <quote> O sucesso é a soma de pequenos esforcos repetidos dias apos dias </quote>  
            <div class="profile-container">
            <div class="dashboard-info">
                <div class="dashboard-info">
                    <div class="info-box">

                <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" width="100px" height="100px" class="profile-img-large">
                    </div>
                    <div class="info-box">
                <p> Nome: <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong></p>
                </div>
                <div class="info-box">
                <form action="" method="post" enctype="multipart/form-data">
                    <label for="foto_perfil">Alterar Foto de Perfil:</label>
                    <input type="file" name="foto_perfil" id="foto_perfil" accept="image/*">
                    <button type="submit">Upload</button>
                </form>
                </div>
            </div>
            <p>Selecione uma funcionalidade no menu à esquerda.</p>
            <div class="dashboard-info">
            <div class="info-box">
                    <h3>Usuários Cadastrados</h3>
                    <p><?php echo $num_usuarios; ?></p>
                </div>
                <div class="info-box">
                    <h3>Veículos Cadastrados</h3>
                    <p><?php echo $num_veiculos; ?></p>
                </div>
                <div class="info-box">
                    <h3>Veículos com Rotas</h3>
                    <p><?php echo $num_veiculos_rotas; ?></p>
                </div>
                <div class="info-box">
                    <h3>Motoristas/Cobradores</h3>
                    <p><?php echo $num_motoristas_cobradores; ?></p>
                </div>
            </div>
            <br>
            <br>
            <div class="chart-container">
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
