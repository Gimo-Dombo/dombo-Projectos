<?php
session_start();
include('db.php');

// Verifique se o usuário está logado e é um cobrador
/*if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] != 'cobrador') {
    header('Location: login.php');
    exit();
}
*/

$user_id = $_SESSION['user_id'];

// Consulta para obter as informações do cobrador
$sql = "SELECT * FROM usuarios WHERE id = $user_id";
$result = $mysqli->query($sql);
$cobrador = $result->fetch_assoc();

// Consulta para obter a viatura associada ao cobrador
$sql_viatura = "SELECT * FROM viaturas WHERE cobrador_id = $user_id";
$result_viatura = $mysqli->query($sql_viatura);
$viatura = $result_viatura->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Cobrador</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <!-- Navegação lateral -->
            <ul>
                <li><a href="cobrador_dashboard.php">Início</a></li>
                <li><a href="chat.php">Chat</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h2>Dashboard do Cobrador</h2>

            <div class="perfil">
                <h3>Perfil do Cobrador</h3>
                <img src="<?= $cobrador['foto_perfil'] ?>" alt="Foto do Cobrador">
                
<p><strong>Nome:</strong> <?= $cobrador['nome'] ?> <?= $cobrador['apelido'] ?></p>
                <p><strong>Anos de Experiência:</strong> <?= $cobrador['anos_experiencia'] ?></p>
                <p><strong>Tipo de Carta de Condução:</strong> <?= $cobrador['tipo_carta'] ?></p>
            </div>

            <div class="viatura">
                <h3>Viatura Associada</h3>
                <?php if ($viatura) { ?>
                    <p><strong>Modelo:</strong> <?= $viatura['modelo'] ?></p>
                    <p><strong>Tipo:</strong> <?= $viatura['tipo'] ?></p>
                    <p><strong>Matrícula:</strong> <?= $viatura['matricula'] ?></p>
                <?php } else { ?>
                    <p>Você não tem uma viatura associada.</p>
                <?php } ?>
            </div>

            <div class="chat">
                <h3>Chat</h3>
                <p>Aqui você pode conversar com motoristas e proprietários.</p>
                <a href="chat.php">Ir para o chat</a>
            </div>
        </div>
    </div>
</body>
</html>