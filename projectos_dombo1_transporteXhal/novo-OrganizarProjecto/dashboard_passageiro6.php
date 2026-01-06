<?php
session_start();
require 'database.php'; // Conexão com o banco de dados

// Mock de dados do usuário
$_SESSION['nome'] = $_SESSION['nome'] ?? 'Passageiro Exemplo';
$_SESSION['foto_perfil'] = $_SESSION['foto_perfil'] ?? 'imagens/default-profile.jpg';

// Upload de foto de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/";
    $file_name = uniqid() . "_" . basename($_FILES["foto_perfil"]["name"]);
    $target_file = $target_dir . $file_name;
    $file_type = pathinfo($target_file, PATHINFO_EXTENSION);
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (in_array(strtolower($file_type), $allowed_types) && move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $target_file)) {
        $_SESSION['foto_perfil'] = $target_file;
    }
}

// Função para obter notícias de Moçambique
function getNoticias() {
    $url = "https://api.moznews.com/v1/noticias?pais=MZ";
    $response = @file_get_contents($url);
    
    if ($response === false) {
        return [["titulo" => "Erro ao obter notícias."]]; // Retorna um erro
    }
    
    $data = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        return [["titulo" => "Erro ao processar as notícias."]]; // Retorna um erro
    }
    
    return $data['noticias'] ?? [["titulo" => "Sem notícias disponíveis."]]; // Retorna as notícias
}

// Função para obter viaturas disponíveis
function getViaturas() {
    global $conn; // Usando a conexão correta com a variável $conn
    $sql = "SELECT id, modelo, matricula, latitude, longitude, status FROM viaturas WHERE disponivel = 1";
    $result = $conn->query($sql);
    $viaturas = [];
    while ($row = $result->fetch_assoc()) {
        $viaturas[] = $row;
    }
    return json_encode($viaturas);
}

// Função para obter o clima
function getClima() {
    $api_key = getenv('OPENWEATHER_KEY'); // Sua chave de API do OpenWeather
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

// Função para obter a localização do usuário (exemplo estático para Maputo)
function getUserLocation() {
    return ['latitude' => '-25.9667', 'longitude' => '32.5833'];
}

// Função para obter viaturas próximas
function getViaturasProximas($latitude, $longitude) {
    global $conn; // Usando a variável $conn
    $latitude = $conn->real_escape_string($latitude);
    $longitude = $conn->real_escape_string($longitude);

    $sql = "
        SELECT v.id, v.modelo, v.capacidade, v.capacidade_maxima, v.disponiveis, v.matricula, v.tipo_veiculo, lv.latitude, lv.longitude
        FROM viaturas v
        JOIN localizacoes_viaturas lv ON v.id = lv.viatura_id
        WHERE v.disponiveis = 1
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

// Obter localização do usuário
$userLocation = getUserLocation();
$latitude = $userLocation['latitude'];
$longitude = $userLocation['longitude'];

// Buscar viaturas próximas ao usuário
$viaturas = getViaturasProximas($latitude, $longitude);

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
    <title>Dashboard do Passageiro</title>
    <link rel="stylesheet" href="estilo126.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        function initMap() {
            var map = L.map('map').setView([-25.9667, 32.5833], 12); // Coordenadas iniciais em Maputo

            // Usando OpenStreetMap como base
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Obtendo viaturas do PHP
            fetch('dashboard_passageiro.php?action=getViaturas')
                .then(response => response.json())
                .then(data => {
                    data.forEach(viatura => {
                        var marker = L.marker([parseFloat(viatura.latitude), parseFloat(viatura.longitude)]).addTo(map).bindPopup(viatura.modelo);
                    });
                });
        }

        window.onload = initMap;
    </script>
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
        <section class="profile-container">
            <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" width="100px" height="100px" class="profile-img-large">
            <p>Usuário: <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong></p>
            <form action="" method="post" enctype="multipart/form-data">
                <label for="foto_perfil">Alterar Foto de Perfil:</label>
                <input type="file" name="foto_perfil" id="foto_perfil">
                <button type="submit">Upload</button>
            </form>
        </section>

        <section class="map-container">
            <h2>Mapa das Viaturas Disponíveis</h2>
            <div id="map" style="height: 400px;"></div>
        </section>

        <section class="noticias-container">
            <h2>Últimas Notícias</h2>
            <ul>
                <?php
                $noticias = getNoticias();
                foreach ($noticias as $noticia) {
                    echo "<li>" . htmlspecialchars($noticia['titulo']) . "</li>";
                }
                ?>
            </ul>
        </section>
    </main>
</div>
</body>
</html>
