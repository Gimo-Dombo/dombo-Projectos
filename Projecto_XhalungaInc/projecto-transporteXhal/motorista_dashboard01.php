<?php
session_start();
include('db.php'); // Inclua a conexão com o banco de dados

// Verifique se o usuário está logado e é um motorista
if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] != 'motorista') {
    header('Location: login.php'); // Redireciona se não for motorista
    exit();
}

$user_id = $_SESSION['user_id'];

// Consulta para obter as informações do motorista
$sql = "SELECT * FROM usuarios WHERE id = $user_id";
$result = $mysqli->query($sql);
$motorista = $result->fetch_assoc();

// Consulta para obter a viatura associada ao motorista
$sql_viatura = "SELECT * FROM viaturas WHERE motorista_id = $user_id";
$result_viatura = $mysqli->query($sql_viatura);
$viatura = $result_viatura->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Motorista</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <!-- Navegação lateral -->
            <ul>
                <li><a href="motorista_dashboard.php">Início</a></li>
                <li><a href="motorista_viatura.php">Minha Viatura</a></li>
                <li><a href="chat.php">Chat</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h2>Dashboard do Motorista</h2>

            <div class="perfil">
                <h3>Perfil do Motorista</h3>
                <img src="<?= $motorista['foto_perfil'] ?>" alt="Foto do Motorista">
                <p><strong>Nome:</strong> <?= $motorista['nome'] ?> <?= $motorista['apelido'] ?></p>
                <p><strong>Anos de Experiência:</strong> <?= $motorista['anos_experiencia'] ?></p>
                <p><strong>Tipo de Carta de Condução:</strong> <?= $motorista['tipo_carta'] ?></p>
            </div>

            <div class="viatura">
                <h3>Viatura Associada</h3>
                <?php if ($viatura) { ?>
                    <p><strong>Modelo:</strong> <?= $viatura['modelo'] ?></p>
                    <p><strong>Tipo:</strong> <?= $viatura['tipo'] ?></p>
                    <p><strong>Matrícula:</strong> <?= $viatura['matricula'] ?></p>
                <?php } else { ?>
                    <p>Você ainda não tem uma viatura associada.</p>
                <?php } ?>
            </div>

            <div class="chat">
                <h3>Chat</h3>
                <!-- Área de chat -->
                <p>Aqui você pode conversar com o proprietário e o cobrador.</p>
                <a href="chat.php">Ir para o chat</a>
            </div>
        </div>
    </div>
</body>
</html>