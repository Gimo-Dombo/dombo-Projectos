<?php
session_start();

// Verifica se o usuário está logado e é do tipo 'passageiro'
/* if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'passageiro') {
    header('Location: login22.php');
    exit();
}  */

// Mock de dados do usuário (para testes)
$_SESSION['nome'] = $_SESSION['nome'] ?? 'Passageiro Exemplo';
$_SESSION['foto_perfil'] = $_SESSION['foto_perfil'] ?? 'imagens/al-elmes-Ri7fRm0PRCc-unsplash.jpg';

// Upload de fotografia
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    $file = $_FILES['foto_perfil'];
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (in_array($file_extension, $allowed_extensions)) {
        $target_file = $target_dir . uniqid("img_") . '.' . $file_extension;
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            $_SESSION['foto_perfil'] = $target_file;
        } else {
            echo "<p style='color:red;'>Erro ao fazer upload da foto.</p>";
        }
    } else {
        echo "<p style='color:red;'>Formato de arquivo inválido. Permitidos: JPG, JPEG, PNG, GIF.</p>";
    }
}

// Código de logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login22.php');
    exit();
}

// Função para obter notícias via API
function getNoticias() {
    $api_key = 'SUA_API_KEY_DO_NEWSAPI';
    $url = "https://newsapi.org/v2/top-headlines?country=br&apiKey=$api_key";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if (isset($data['articles'])) {
        $noticias = [];
        foreach ($data['articles'] as $article) {
            $noticias[] = $article['title'];
        }
        return $noticias;
    }

    return ["Erro ao obter notícias."];
}

// Função para obter informações de tráfego via API
function getTrafego() {
    $api_key = 'SUA_API_KEY_DO_HERE_MAPS';
    $latitude = '-25.9667'; // Latitude de exemplo
    $longitude = '32.5833'; // Longitude de exemplo
    $url = "https://traffic.ls.hereapi.com/traffic/6.3/incidents.json?apiKey=$api_key&prox=$latitude,$longitude,5000";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if (isset($data['TRAFFIC_ITEMS']['TRAFFIC_ITEM'])) {
        $trafego = [];
        foreach ($data['TRAFFIC_ITEMS']['TRAFFIC_ITEM'] as $item) {
            $trafego[] = $item['TRAFFIC_ITEM_DESCRIPTION'][0]['value'];
        }
        return implode('<br>', $trafego);
    }

    return "Erro ao obter informações de tráfego.";
}

// Função para obter informações do clima via API
function getClima() {
    $api_key = 'SUA_API_KEY_DO_OPENWEATHER';
    $cidade = 'Maputo'; // Cidade de exemplo
    $url = "https://api.openweathermap.org/data/2.5/weather?q=$cidade&units=metric&lang=pt_br&appid=$api_key";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if (isset($data['main'])) {
        return "Clima atual: " . $data['main']['temp'] . "°C, " . ucfirst($data['weather'][0]['description']);
    }

    return "Erro ao obter informações do clima.";
}

// Função para obter rotas e viaturas
function getRotasViaturas($conn) {
    $query = "SELECT rota.nome AS rota_nome, viatura.matricula AS viatura_matricula 
              FROM rotas rota 
              JOIN viaturas viatura ON rota.viatura_id = viatura.id";
    $result = $conn->query($query);
    $rotas_viaturas = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $rotas_viaturas[] = "Rota: " . $row['rota_nome'] . " - Viatura: " . $row['viatura_matricula'];
        }
    } else {
        echo "<p style='color:red;'>Erro ao buscar rotas e viaturas.</p>";
    }
    return $rotas_viaturas;
}

// Consultas ao banco de dados
$conn = new mysqli("localhost", "root", "", "transporte");

// Verifica a conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$noticias = getNoticias();
$trafego = getTrafego();
$clima = getClima();
$rotas_viaturas = getRotasViaturas($conn);

// Fecha a conexão
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Passageiro</title>
    <link rel="stylesheet" href="estilo126.css">
</head>
<body>
    <header class="top-bar">
        <h1>Dashboard do Passageiro</h1>
        <div class="user-info">
            <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" class="profile-img-small">
            <span>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?></span>
            <a href="?logout=true">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <ul>
                <li><a href="confirmar_reservas2.php">Confirmar Reservas</a></li>
                <li><a href="view_schedule.php">Minha Agenda</a></li>
                <li><a href="cadastro_associar_cobrador.php">Associar Viatura ao Cobrador</a></li>
                <li><a href="registro_pagamento.php">Registrar Pagamentos</a></li>
                <li><a href="api_rota2.html">API de Rotas</a></li>
                <li><a href="visualizar_viagens.php">Visualizar Viagens</a></li>
                <li><a href="listar_notificacoes.php">Notificações</a></li>
                <li><a href="motorista5.php">Finalizar o Cadastro</a></li>
                <li><a href="dashboard_motorista1.php">Meu Perfil</a></li>
            </ul>
        </aside>
        <main class="content">
            <h2>Bem-vindo ao Dashboard</h2>
            <section class="dashboard-info">
                <div class="info-box">
                    <h3>Notícias</h3>
                    <ul>
                        <?php foreach ($noticias as $noticia): ?>
                            <li><?php echo htmlspecialchars($noticia); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="info-box">
                    <h3>Tráfego</h3>
                    <p><?php echo htmlspecialchars($trafego); ?></p>
                </div>
                <div class="info-box">
                    <h3>Clima</h3>
                    <p><?php echo htmlspecialchars($clima); ?></p>
                </div>
                <div class="info-box">
                    <h3>Rotas e Viaturas</h3>
                    <ul>
                        <?php foreach ($rotas_viaturas as $rota_viatura): ?>
                            <li><?php echo htmlspecialchars($rota_viatura); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </section>
        </main>
    </div>
    <style>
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
    </style>
</body>
</html>
