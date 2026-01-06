<?php
session_start();

// Simulação para fins de teste (substitua pelos valores reais do banco de dados).
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'cobrador') {
    header('Location: login22.php');
    exit();
}

// Mock de dados do usuário (substituir pelos valores reais do banco de dados).
$_SESSION['nome'] = $_SESSION['nome'] ?? 'Proprietário Exemplo';
$_SESSION['foto_perfil'] = $_SESSION['foto_perfil'] ?? 'imagens/al-elmes-Ri7fRm0PRCc-unsplash.jpg'; // Caminho da foto padrão.

// Código para upload de fotografia
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["foto_perfil"]["name"]);
    if (move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $target_file)) {
        $_SESSION['foto_perfil'] = $target_file;
    } else {
        echo "Erro ao fazer upload da foto.";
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
        <h1> Xhalunnga Inc. </h1>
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
                <li><a href="api_rota2.html"> Rotas Disponíveis </a></li>
                <li><a href="compra_bilhete.php"> Compra de Bilhetes </a></li>
                <li><a href="listar_notificacoes.php"> Notificacoes </a></li>
                <li><a href="finalizar_cadastro_cobrador.php">Finalizar o Cadastro</a></li>
                <li><a href="perfil_cobrador.php"> Meu Perfil </a></li>
            </ul>
        </aside>
        <main class="content">
            <h2>Bem-vindo Cobrador</h2>
            <h6> <?php echo htmlspecialchars($_SESSION['nome']); ?> </h6>
            <quote> O sucesso é a soma de pequenos esforcos repetidos dias apos dias </quote> 
            <div class="profile-container">
            <div class="dashboard-info">
                <div class="dashboard-info">
                    <div class="info-box">
                <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" width="100px" height="100px" class="profile-img-large">
                    </div>
                    <div class="info-box">
                <p>Usuário: <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong></p>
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
