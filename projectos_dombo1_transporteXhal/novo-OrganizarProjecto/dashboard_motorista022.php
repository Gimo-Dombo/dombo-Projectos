<?php
session_start();
include 'database.php'; // Include database connection

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'motorista') {
    header('Location: login22.php');
    exit();
}

// Fetch user data from the database
$user_id = $_SESSION['usuario_id'];
$sql = "SELECT nome, foto_perfil FROM usuarios WHERE id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$_SESSION['nome'] = $user['nome'];
$_SESSION['foto_perfil'] = $user['foto_perfil'] ?? 'imagens/al-elmes-Ri7fRm0PRCc-unsplash.jpg';

// Código para upload de fotografia
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["foto_perfil"]["name"]);
    if (move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $target_file)) {
        // Update the photo path in the database
        $sql = "UPDATE usuarios SET foto_perfil = '$target_file' WHERE id = $user_id";
        $conn->query($sql);
        $_SESSION['foto_perfil'] = $target_file;
    } else {
        echo "Erro ao fazer upload da foto.";
    }
}

// Função para obter o clima
// Função para obter informações do clima em tempo real
// Função para obter o clima usando Meteoblue Free Weather API
function getClima() {
    $apiKey = "x9iEdcvpuM42YNkII"; // Substitua pela sua chave de API Meteoblue
    $latitude = "-25.9667"; // Latitude de Maputo
    $longitude = "32.5833"; // Longitude de Maputo
    $url = "https://api.meteoblue.com/weather/forecast?apikey={$apiKey}&lat={$latitude}&lon={$longitude}&units=C";

    $response = @file_get_contents($url);
    if ($response) {
        $dados = json_decode($response, true);
        if ($dados && isset($dados['temperature'])) {
            return "Temperatura atual: " . $dados['temperature']['2m'] . "°C, " . $dados['description'];
        }
    }
    return "Informações do clima não disponíveis.";
}

$clima = getClima();


// Função para obter notícias de Moçambique
function getNoticias() {
    $feeds = [
        "https://www.opais.co.mz/feed/",
        "https://www.jornalnoticias.co.mz/feed/",
        "https://cartamz.com/feed/",
        "https://www.dw.com/pt-002/rss-xml/s-12128"
    ];

    $noticias = [];

    foreach ($feeds as $feed_url) {
        $rss = @simplexml_load_file($feed_url);
        if ($rss) {
            foreach ($rss->channel->item as $item) {
                $noticias[] = [
                    "titulo" => (string)$item->title,
                    "link" => (string)$item->link
                ];
            }
        }
    }
    return !empty($noticias) ? $noticias : [["titulo" => "Sem notícias disponíveis."]];
}

// Código de logout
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
    <link rel="stylesheet" href="estilo1299.css">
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
            fetch('dashboard_passageiro.php?action=getViaturasDisponiveis')
                .then(response => response.json())
                .then(data => {
                    data.forEach(viatura => {
                        var marker = L.marker([parseFloat(viatura.latitude), parseFloat(viatura.longitude)]).addTo(map).bindPopup(viatura.modelo + ' (Disponível)');
                    });
                });

            fetch('dashboard_passageiro.php?action=getViaturasEmCirculacao')
                .then(response => response.json())
                .then(data => {
                    data.forEach(viatura => {
                        var marker = L.marker([parseFloat(viatura.latitude), parseFloat(viatura.longitude)]).addTo(map).bindPopup(viatura.modelo + ' (Em Circulação)');
                    });
                });
        }

        function resetForm() {
            document.getElementById('mensagemForm').reset();
        }

        window.onload = initMap;
    </script>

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
        .user-info img{
    border-radius: 50%;
}
    </style>
</head>
<body>
    <header class="top-bar">
        <h1> Xhalunga Inc. </h1>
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
                <li><a href="view_schedule.php"> Minha Agenda </a></li>
                <li><a href="cadastro_associar_cobrador.php">Associar Viatura ao Cobrador</a></li>
                <li><a href="registo_pagamento.php"> Registar Pagamentos </a></li>
                <li><a href="api_rota2.html">API de Rotas</a></li>
                <li><a href="visualizar_viagens.php"> Visualizar Viagens </a></li>
                <li><a href="listar_notificacoes.php"> Notificacoes </a></li>
                <li><a href="motorista5.php">Finalizar o Cadastro</a></li>
                <li><a href="dashboard_motorista1.php"> Meu Perfil </a></li>
            </ul>
        </aside>
        <main class="content">
            <h2>Bem-vindo Motorista  </h2> 
            <h6> <?php echo htmlspecialchars($_SESSION['nome']); ?> </h6>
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
    </div>
    <div class="info-box">
                <form action="" method="post" enctype="multipart/form-data">
                    <label for="foto_perfil">Alterar Foto de Perfil:</label>
                    <input type="file" name="foto_perfil" id="foto_perfil">
                    <button type="submit">Upload</button>
                </form>
    </div>
                </div>
            </div>

            <section class="dashboard-info">
                <div class="info-box">
                    <h3>Notícias</h3>
                    <p><!-- Código para exibir notícias -->
                    <?php
                $noticias = getNoticias();
                foreach ($noticias as $noticia) {
                    $titulo = $noticia['titulo'] ?? 'Título não disponível';
                    $link = $noticia['link'] ?? '#';
                    echo "<li><a href='" . htmlspecialchars($link) . "' target='_blank'>" . htmlspecialchars($titulo) . "</a></li>";
                }
                ?>
                    </p>
                </div>
                <div class="info-box">
                    <h3>Tráfego</h3>
                    <p><!-- Código para exibir informações de tráfego --></p>
                </div>
                <div class="info-box">
                    <h3>Clima</h3>
                    <p><!-- Código para exibir informações do clima --></p>
                    <h2>Clima Atual</h2>
            <p><?php echo htmlspecialchars($clima); ?></p>
                </div>
                <div class="info-box">
                    <h3>Rotas e Viaturas</h3>
                    <p><!-- Código para exibir rotas e viaturas --></p>
                    <h2>Mapa das Viaturas Disponíveis e em Circulação</h2>
            <div id="map" style="height: 400px;"></div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
