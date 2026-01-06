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


// Função para obter rotas e viaturas
function getRotasViaturas($conn) {
    $sql = "SELECT rotas.nome_rota AS rota_nome, viatura.matricula AS viatura_matricula 
            FROM rota rotas 
            JOIN viaturas viatura ON rotas.veiculo_id = viatura.id";

    $result = $conn->query($sql);

    if (!$result) {
        die("Erro na consulta SQL: " . $conn->error);
    }

    $rotas_viaturas = [];
    while ($row = $result->fetch_assoc()) {
        $rotas_viaturas[] = "Rota: " . $row['rota_nome'] . " - Viatura: " . $row['viatura_matricula'];
    }

    return $rotas_viaturas;
}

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


$num_usuarios = $conn->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'];
$num_veiculos = $conn->query("SELECT COUNT(*) AS total FROM viaturas")->fetch_assoc()['total'];
$num_motoristas_cobradores = $conn->query("SELECT COUNT(*) AS total FROM usuarios WHERE tipo_usuario IN ('motorista', 'cobrador')")->fetch_assoc()['total'];
$_SESSION['foto_perfil'] = $conn->query("SELECT foto_perfil FROM usuarios WHERE id = " . intval($_SESSION['usuario_id']))->fetch_assoc()['foto_perfil'];

$num_veiculos_rotas = $conn->query("
    SELECT 
        COUNT(DISTINCT viatura_id) AS total,
        terminal_partida,
        terminal_destino,
        viagem_id
    FROM motoristas
    JOIN rotas ON motoristas.rota_id = rotas.id
    WHERE motoristas.rota_id IS NOT NULL
    GROUP BY terminal_partida, terminal_destino, viagem_id
")->fetch_all(MYSQLI_ASSOC);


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
    <link rel="stylesheet" href="estilo1299.css">
    <link rel="stylesheet" href="utilizadores_cadastrados.css">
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
        <h1> Xhalunga Inc</h1>
        <div class="user-info">
            <img src="<?php echo $_SESSION['foto_perfil'] ?? 'uploads/exemplo_perfil.jpg'; ?>" alt="Foto do Usuário" class="profile-img-small">
            <span>Bem-vindo, <?php echo $_SESSION['nome']; ?></span>
            <a href="?logout=true">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <ul>
                <li><a href="proprietario_dashboardExp.php">Visão Geral</a></li>
                <li><a href="cadastro_viatura002.php">Cadastrar Viaturas</a></li>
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
            <h2>Bem-vindo Proprietário </h2>
            <h6> <?php echo htmlspecialchars($_SESSION['nome']); ?> </h6>
            <quote> O sucesso é a soma de pequenos esforcos repetidos dias apos dias </quote>  
            <div class="profile-container">
                <div class="dashboard-info">
                <div class="dashboard-info">
                    <div class="info-box">
           
                <img src="<?php echo $_SESSION['foto_perfil'] ?? 'uploads/exemplo_perfil.jpg'; ?>" alt="Foto do Usuário" class="profile-img-large">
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
                    <h3>Rotas e Viaturas</h3>
                    <ul>
                        <?php foreach ($rotas_viaturas as $rota_viatura): ?>
                            <li><?php echo $rota_viatura; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <h2>Estatísticas</h2>
                    <div class="dashboard-info">
                    <div class="info-box">
                    <p>Total de Usuários: <?php echo $num_usuarios; ?></p>
                    </div>
                    <div class="info-box">
                    <p>Total de Veículos: <?php echo $num_veiculos; ?></p>
                    </div>
                    <div class="info-box">
                    <p>Total de Veículos em Rotas: <?php echo count($num_veiculos_rotas); ?></p>
                    </div>
                    <div class="info-box">
                    <p>Total de Motoristas e Cobradores: <?php echo $num_motoristas_cobradores; ?></p>
                    <?php foreach ($num_veiculos_rotas as $dado): ?>
                        <li>Total Veículos: <?php echo $dado['total']; ?></li>
                        <li>Partida: <?php echo $dado['terminal_partida']; ?></li>
                        <li>Destino: <?php echo $dado['terminal_destino']; ?></li>
                        <li>Viagem ID: <?php echo $dado['viagem_id']; ?></li>
                        <br>
                    <?php endforeach; ?>
                </div>
                    </div>
                    </section>
                    
            <p>Selecione uma funcionalidade no menu à esquerda.</p>
            <section class="dashboard-info">
            <div class="info-box">
                    <h3>Rotas e Viaturas</h3>
                    <p><!-- Código para exibir rotas e viaturas --></p>
                    <h2>Mapa das Viaturas Disponíveis e em Circulação</h2>
            <div id="map" style="height: 400px;"></div>
                </div>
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
                    <p><?php echo $trafego; ?></p>
                </div>
                <div class="info-box">
                    <h3>Clima</h3>
                    <p><!-- Código para exibir informações do clima --></p>
                    <h2>Clima Atual</h2>
            <p><?php echo htmlspecialchars($clima); ?></p>
                </div>
                </div>
               
            </section>
        </main>
    </div>
</body>
</html>

