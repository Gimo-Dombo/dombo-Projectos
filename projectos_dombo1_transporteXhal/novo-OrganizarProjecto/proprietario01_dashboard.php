<?php
session_start();
include 'database.php';

// Redireciona para o login se o usuário não for proprietário
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}

// Mock de dados do usuário
$_SESSION['nome'] = $_SESSION['nome'] ?? 'Proprietário Exemplo';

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
        $conn = new mysqli("localhost", "root", "", "transporte");

        if ($conn->connect_error) {
            die("Conexão falhou: " . $conn->connect_error);
        }

        $sql = "UPDATE usuarios SET foto_perfil = '$target_file' WHERE id = " . intval($_SESSION['user_id']);
        if ($conn->query($sql) === TRUE) {
            $_SESSION['foto_perfil'] = $target_file;
        } else {
            echo "Erro ao atualizar a imagem: " . $conn->error;
        }
        $conn->close();
    } else {
        echo "Erro ao fazer upload da imagem.";
    }
}

// Função para obter notícias via API
function getNoticias() {
    $api_key = 'SUA_API_KEY_DO_NEWSAPI';
    $url = "https://newsapi.org/v2/top-headlines?country=br&apiKey=$api_key";

    $response = @file_get_contents($url);
    if ($response === false) {
        return ["Erro ao obter notícias."];
    }

    $data = json_decode($response, true);

    if (isset($data['articles'])) {
        return array_map(fn($article) => $article['title'], $data['articles']);
    }

    return ["Erro ao obter notícias."];
}

// Função para obter informações de tráfego via API
function getTrafego() {
    $api_key = 'SUA_API_KEY_DO_HERE_MAPS';
    $latitude = '-25.9667'; // Latitude de exemplo
    $longitude = '32.5833'; // Longitude de exemplo
    $url = "https://traffic.ls.hereapi.com/traffic/6.3/incidents.json?apiKey=$api_key&prox=$latitude,$longitude,5000";

    $response = @file_get_contents($url);
    if ($response === false) {
        return "Erro ao obter informações de tráfego.";
    }

    $data = json_decode($response, true);

    if (isset($data['TRAFFIC_ITEMS']['TRAFFIC_ITEM'])) {
        return implode('<br>', array_map(fn($item) => $item['TRAFFIC_ITEM_DESCRIPTION'][0]['value'], $data['TRAFFIC_ITEMS']['TRAFFIC_ITEM']));
    }

    return "Erro ao obter informações de tráfego.";
}

// Função para obter informações do clima via API
function getClima() {
    $api_key = 'SUA_API_KEY_DO_OPENWEATHER';
    $cidade = 'Maputo'; // Cidade de exemplo
    $url = "https://api.openweathermap.org/data/2.5/weather?q=$cidade&units=metric&lang=pt_br&appid=$api_key";

    $response = @file_get_contents($url);
    if ($response === false) {
        return "Erro ao obter informações do clima.";
    }

    $data = json_decode($response, true);

    if (isset($data['main'])) {
        return "Clima atual: " . $data['main']['temp'] . "°C, " . ucfirst($data['weather'][0]['description']);
    }

    return "Erro ao obter informações do clima.";
}

// Função para obter rotas e viaturas
function getRotasViaturas($conn) {
    $sql = "SELECT rotas.nome_rota AS rota_nome, viatura.matricula AS viatura_matricula 
            FROM rota rotas 
            JOIN viaturas viatura ON rotas.veiculo_id = viatura.id";

    $result = $conn->query($sql);

    if (!$result) {
        // Verifica se a consulta retornou um erro
        die("Erro na consulta SQL: " . $conn->error);
    }

    $rotas_viaturas = [];
    while ($row = $result->fetch_assoc()) {
        $rotas_viaturas[] = "Rota: " . $row['rota_nome'] . " - Viatura: " . $row['viatura_matricula'];
    }

    return $rotas_viaturas;
}


// Consultas ao banco de dados
$conn = new mysqli("localhost", "root", "", "transporte");

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$num_usuarios = $conn->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'];
$num_veiculos = $conn->query("SELECT COUNT(*) AS total FROM viaturas")->fetch_assoc()['total'];
$num_veiculos_rotas = $conn->query("SELECT COUNT(DISTINCT viatura_id) AS total FROM motoristas WHERE rota_id IS NOT NULL")->fetch_assoc()['total'];
$num_motoristas_cobradores = $conn->query("SELECT COUNT(*) AS total FROM usuarios WHERE tipo_usuario IN ('motorista', 'cobrador')")->fetch_assoc()['total'];
$_SESSION['foto_perfil'] = $conn->query("SELECT foto_perfil FROM usuarios WHERE id = " . intval($_SESSION['usuario_id']))->fetch_assoc()['foto_perfil'];

$noticias = getNoticias();
$trafego = getTrafego();
$clima = getClima();
$rotas_viaturas = getRotasViaturas($conn);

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
        .profile-img-small, .profile-img-large {
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <header class="top-bar">
        <h1>Proprietário Dashboard</h1>
        <div class="user-info">
            <!-- Foto de perfil -->
            <img src="<?php echo $_SESSION['foto_perfil'] ?? 'uploads/exemplo_perfil.jpg'; ?>" alt="Foto do Usuário" class="profile-img-small">
            <span>Bem-vindo, <?php echo $_SESSION['nome']; ?></span>
            <a href="?logout=true">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <ul>
                <li><a href="proprietario_dashboardExp.php">Visão Geral</a></li>
                <li><a href="cadastro_viaturas.php">Cadastrar Viaturas</a></li>
                <li><a href="cadastro_associar_cobrador.php">Associar Viatura ao Cobrador</a></li>
                <li><a href="cadastro_associr_motorista.php">Associar Viatura ao Motorista</a></li>
                <li><a href="api_rota2.html">API de Rotas</a></li>
                <li><a href="associacao_cobrador.php">Associação de Cobrador</a></li>
                <li><a href="alterar_status.php"> Alterar Status </a></li>
                <li><a href="listar_notificacoes.php"> Notificações </a></li>
                <li><a href="proprietario_dashboardExp.php"> Minhas Tarefas e Viaturas </a></li>
                <li><a href="proprietario2.php">Finalizar o Cadastro</a></li>
                <li><a href="proprietario_perfil.php"> Meu Perfil </a></li>
            </ul>
        </aside>
        <main class="content">
            <h2>Bem-vindo ao Proprietário Dashboard</h2>
            <div class="profile-container">
                <img src="<?php echo $_SESSION['foto_perfil'] ?? 'uploads/exemplo_perfil.jpg'; ?>" alt="Foto do Usuário" class="profile-img-large">
                <p>Usuário: <strong><?php echo $_SESSION['nome']; ?></strong></p>
            </div>
            <p>Selecione uma funcionalidade no menu à esquerda.</p>
            <section class="dashboard-info">
                <div class="info-box">
                    <h3>Notícias</h3>
                    <ul>
                        <?php foreach ($noticias as $noticia): ?>
                            <li><?php echo $noticia; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="info-box">
                    <h3>Tráfego</h3>
                    <p><?php echo $trafego; ?></p>
                </div>
                <div class="info-box">
                    <h3>Clima</h3>
                    <p><?php echo $clima; ?></p>
                </div>
                <div class="info-box">
                    <h3>Rotas e Viaturas</h3>
                    <ul>
                        <?php foreach ($rotas_viaturas as $rota_viatura): ?>
                            <li><?php echo $rota_viatura; ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <h2>Estatísticas</h2>
            <p>Total de Usuários: <?php echo $num_usuarios; ?></p>
            <p>Total de Veículos: <?php echo $num_veiculos; ?></p>
            <p>Total de Veículos em Rotas: <?php echo $num_veiculos_rotas; ?></p>
            <p>Total de Motoristas e Cobradores: <?php echo $num_motoristas_cobradores; ?></p>
                </div>
            </section>
        </main>
    </div>
</body>
</html>

