<?php
session_start();
require 'database.php'; // Conexão ao banco de dados

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'passageiro') {
    header('Location: login22.php');
    exit();
}

$_SESSION['nome'] = $_SESSION['nome'] ?? 'Passageiro Exemplo';
$_SESSION['foto_perfil'] = $_SESSION['foto_perfil'] ?? 'imagens/default-profile.jpg';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/";
    $file_name = uniqid() . "_" . basename($_FILES["foto_perfil"]["name"]);
    $target_file = $target_dir . $file_name;
    $file_type = pathinfo($target_file, PATHINFO_EXTENSION);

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

function getNoticias() {
    return ["Notícia 1", "Notícia 2", "Notícia 3"];
}

function getClima() {
    return "Clima atual: 28°C, ensolarado";
}

function getUserLocation() {
    return ['latitude' => '-25.9667', 'longitude' => '32.5833'];
}

function getViaturasProximas($latitude, $longitude) {
    global $conn;
    $sql = "SELECT * FROM viaturas WHERE disponiveis = 1";
    $result = $conn->query($sql);
    $viaturas = [];
    while ($row = $result->fetch_assoc()) {
        $viaturas[] = $row;
    }
    return $viaturas;
}

function solicitarEmbarque($viaturaId) {
    global $conn;
    $sql = "SELECT capacidade, capacidade_maxima FROM viaturas WHERE id = '$viaturaId'";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        if ($row['capacidade'] >= $row['capacidade_maxima']) {
            return "A viatura está lotada.";
        } else {
            $conn->query("UPDATE viaturas SET capacidade = capacidade + 1 WHERE id = '$viaturaId'");
            return "Pedido de embarque realizado!";
        }
    }
    return "Viatura não encontrada.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['viatura_id'])) {
    $mensagemEmbarque = solicitarEmbarque($_POST['viatura_id']);
}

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
    <title>Passageiro Dashboard</title>
    <link rel="stylesheet" href="estilo126.css">
</head>
<body>
    <header class="top-bar">
        <h1>Passageiro Dashboard</h1>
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
                <li><a href="visualizar_viagens.php"> Visualizar Viagens </a></li>
            </ul>
        </aside>
        <main class="content">
            <h2>Bem-vindo ao Passageiro Dashboard</h2>
            <div class="profile-container">
                <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" class="profile-img-large">
                <p>Usuário: <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong></p>
                <form action="" method="post" enctype="multipart/form-data">
                    <label for="foto_perfil">Alterar Foto de Perfil:</label>
                    <input type="file" name="foto_perfil" id="foto_perfil">
                    <button type="submit">Upload</button>
                </form>
            </div>
            <section class="dashboard-info">
                <div class="info-box">
                    <h3>Notícias</h3>
                    <p><?php echo implode('<br>', getNoticias()); ?></p>
                </div>
                <div class="info-box">
                    <h3>Clima</h3>
                    <p><?php echo getClima(); ?></p>
                </div>
                <div class="info-box">
                    <h3>Viaturas Próximas</h3>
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
                        <label for="viatura_id">Solicitar Embarque:</label>
                        <select name="viatura_id" id="viatura_id" required>
                            <?php
                            foreach ($viaturas as $viatura) {
                                echo "<option value=\"" . htmlspecialchars($viatura['id']) . "\">" . htmlspecialchars($viatura['modelo']) . "</option>";
                            }
                            ?>
                        </select>
                        <button type="submit">Solicitar</button>
                    </form>
                    <?php if (isset($mensagemEmbarque)) { echo "<p>$mensagemEmbarque</p>"; } ?>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
