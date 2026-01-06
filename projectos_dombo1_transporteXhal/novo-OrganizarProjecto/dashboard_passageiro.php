<?php
session_start();
require 'database.php'; // Conexão ao banco de dados

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'passageiro') {
    header('Location: login22.php');
    exit();
}

// Mock de dados do usuário
$_SESSION['nome'] = $_SESSION['nome'] ?? 'Passageiro Exemplo';
$_SESSION['foto_perfil'] = $_SESSION['foto_perfil'] ?? 'imagens/default-profile.jpg';

// Código para upload de fotografia
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/";
    $file_name = uniqid() . "_" . basename($_FILES["foto_perfil"]["name"]);
    $target_file = $target_dir . $file_name;
    $file_type = pathinfo($target_file, PATHINFO_EXTENSION);

    // Verificar tipos permitidos
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array(strtolower($file_type), $allowed_types)) {
        if (move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $target_file)) {
            $_SESSION['foto_perfil'] = $target_file;
        } else {
            echo "Erro ao fazer upload da foto.";
        }
    } else {
        echo "Formato de arquivo inválido.";
    }
}

// Funções para consumir APIs externas
function getNoticias() {
    $api_key = getenv('NEWSAPI_KEY');
    $url = "https://newsapi.org/v2/top-headlines?country=br&apiKey=$api_key";

    $response = @file_get_contents($url);
    if ($response === false) {
        return ["Erro ao obter notícias."];
    }

    $data = json_decode($response, true);
    if (isset($data['articles'])) {
        return array_map(fn($article) => $article['title'], $data['articles']);
    }

    return ["Nenhuma notícia encontrada."];
}

function getTrafego() {
    $api_key = getenv('HERE_MAPS_KEY');
    $latitude = '-25.9667';
    $longitude = '32.5833';
    $url = "https://traffic.ls.hereapi.com/traffic/6.3/incidents.json?apiKey=$api_key&prox=$latitude,$longitude,5000";

    $response = @file_get_contents($url);
    if ($response === false) {
        return "Erro ao obter informações de tráfego.";
    }

    $data = json_decode($response, true);
    if (isset($data['TRAFFIC_ITEMS']['TRAFFIC_ITEM'])) {
        return implode('<br>', array_map(fn($item) => $item['TRAFFIC_ITEM_DESCRIPTION'][0]['value'], $data['TRAFFIC_ITEMS']['TRAFFIC_ITEM']));
    }

    return "Sem dados de tráfego.";
}

function getClima() {
    $api_key = getenv('OPENWEATHER_KEY');
    $cidade = 'Maputo';
    $url = "https://api.openweathermap.org/data/2.5/weather?q=$cidade&units=metric&lang=pt_br&appid=$api_key";

    $response = @file_get_contents($url);
    if ($response === false) {
        return "Erro ao obter informações do clima.";
    }

    $data = json_decode($response, true);
    if (isset($data['main'])) {
        return "Clima atual: " . $data['main']['temp'] . "°C, " . ucfirst($data['weather'][0]['description']);
    }

    return "Sem informações do clima.";
}

// Obter localização do usuário
function getUserLocation() {
    return ['latitude' => '-25.9667', 'longitude' => '32.5833'];
}

// SQL para buscar viaturas próximas
function getViaturasProximas($latitude, $longitude) {
    global $conn;

    $latitude = $conn->real_escape_string($latitude);
    $longitude = $conn->real_escape_string($longitude);

    $sql = "
        SELECT v.id, v.modelo, v.capacidade, v.capacidade_maxima, v.disponivel, v.matricula, v.tipo_veiculo, lv.latitude, lv.longitude
        FROM viaturas v
        JOIN localizacoes_viaturas lv ON v.id = lv.viatura_id
        WHERE v.disponivel = 1
        AND ST_Distance_Sphere(point(lv.longitude, lv.latitude), point($longitude, $latitude)) <= 5000
    ";

    $result = $conn->query($sql);
    $viaturas = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $viaturas[] = $row;
        }
    }
    return $viaturas;
}

// Solicitar embarque
function solicitarEmbarque($viaturaId) {
    global $conn;

    $viaturaId = $conn->real_escape_string($viaturaId);

    $sql = "SELECT capacidade, capacidade_maxima FROM viaturas WHERE id = $viaturaId";
    $result = $conn->query($sql);

    if ($result && $row = $result->fetch_assoc()) {
        if ($row['capacidade'] >= $row['capacidade_maxima']) {
            return "A viatura está lotada. Por favor, escolha outra.";
        } else {
            $sql_update = "UPDATE viaturas SET capacidade = capacidade + 1 WHERE id = $viaturaId";
            $conn->query($sql_update);
            return "Pedido de embarque realizado com sucesso!";
        }
    }
    return "Viatura não encontrada.";
}

// Processar solicitação de embarque via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['viatura_id'])) {
    $mensagemEmbarque = solicitarEmbarque($_POST['viatura_id']);
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login22.php');
    exit();
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proprietário Dashboard</title>
    <link rel="stylesheet" href="estilo126.css">
</head>
<body>
    <header class="top-bar">
        <h1>Proprietário Dashboard</h1>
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
                <li><a href="confirmar_reservas2.php"> Confirmar Reservas </a></li>
                <li><a href="disponibilizar.php"> Minha Agenda </a></li>
                <li><a href="cadastro_associar_cobrador.php">Associar Viatura ao Cobrador</a></li>
                <li><a href="registro_pagamento.php"> Registar Pagamentos </a></li>
                <li><a href="api_rota2.html">API de Rotas</a></li>
                <li><a href="visualizar_viagens.php"> Visualizar Viagens </a></li>
                <li><a href="listar_notificacoes.php"> Notificacoes </a></li>
                <li><a href="finalizar_passageiro.php">Finalizar o Cadastro</a></li>
                <li><a href="dashboard_motorista1.php"> Meu Perfil </a></li>
            </ul>
        </aside>
        <main class="content">
            <h2>Bem-vindo ao Passageiro Dashboard</h2>
            <div class="profile-container">
                <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" width="100px" height="100px" class="profile-img-large">
                <p>Usuário: <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong></p>
                <form action="" method="post" enctype="multipart/form-data">
                    <label for="foto_perfil">Alterar Foto de Perfil:</label>
                    <input type="file" name="foto_perfil" id="foto_perfil">
                    <button type="submit">Upload</button>
                </form>
            </div>
            <p>Selecione uma funcionalidade no menu à esquerda.</p>
            <section class="dashboard-info">
                <div class="info-box">
                    <h3>Notícias</h3>
                    <p><?php echo implode('<br>', getNoticias()); ?></p>
                </div>
                <div class="info-box">
                    <h3>Tráfego</h3>
                    <p><?php echo getTrafego(); ?></p>
                </div>
                <div class="info-box">
                    <h3>Clima</h3>
                    <p><?php echo getClima(); ?></p>
                </div>
                <div class="info-box">
                    <h3>Rotas e Viaturas</h3>
                    <p>
                        <?php
                        $location = getUserLocation();
                        $viaturas = getViaturasProximas($location['latitude'], $location['longitude']);
                        foreach ($viaturas as $viatura) {
                            echo "Viatura: " . htmlspecialchars($viatura['modelo']) . " - " . ($viatura['capacidade'] >= $viatura['capacidade_maxima'] ? "Lotado" : "Disponível") . "<br>";
                        }
                        ?>
                    </p>
                    <form action="" method="post">
                        <label for="viatura_id">Solicitar Embarque na Viatura:</label>
                        <select name="viatura_id" id="viatura_id" required>
                            <?php
                            foreach ($viaturas as $viatura) {
                                echo "<option value=\"" . htmlspecialchars($viatura['id']) . "\">" . htmlspecialchars($viatura['matricula'] . " - " . $viatura['modelo'] . " - " . $viatura['tipo_veiculo']) . "</option>";
                            }
                            ?>
                        </select>
                        <button type="submit">Solicitar Embarque</button>
                    </form>
                    <?php if (isset($mensagemEmbarque)) { echo "<p>$mensagemEmbarque</p>"; } ?>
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
