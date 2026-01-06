<?php
session_start();
include('db.php');

// Verifique se o usuário está logado e é um proprietário
/* if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] != 'proprietario') {
    header('Location: login.php');
    exit();
}
*/

$user_id = $_SESSION['user_id'];

// Consulta para obter as informações do proprietário
$sql = "SELECT * FROM usuarios WHERE id = $user_id";
$result = $mysqli->query($sql);
$proprietario = $result->fetch_assoc();

// Consulta para obter as viaturas associadas ao proprietário
$sql_viaturas = "SELECT * FROM viaturas WHERE proprietario_id = $user_id";
$result_viaturas = $mysqli->query($sql_viaturas);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Proprietário</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <!-- Navegação lateral -->
            <ul>
                <li><a href="proprietario_dashboard.php">Início</a></li>
                <li><a href="gerenciar_viaturas.php">Gerenciar Viaturas</a></li>
                <li><a href="motoristas_associados.php">Motoristas Associados</a></li>
                <li><a href="chat.php">Chat</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h2>Dashboard do Proprietário</h2>

            <div class="perfil">
                <h3>Perfil do Proprietário</h3>
                <img src="<?= $proprietario['foto_perfil'] ?>" alt="Foto do Proprietário">
                <p><strong>Nome:</strong> <?= $proprietario['nome'] ?> <?= $proprietario['apelido'] ?></p>
            </div>

            <div class="viaturas">
                <h3>Viaturas Associadas</h3>
                <?php while ($viatura = $result_viaturas->fetch_assoc()) { ?>
                    <p><strong>Modelo:</strong> <?= $viatura['modelo'] ?></p>
                    <p><strong>Tipo:</strong> <?= $viatura['tipo'] ?></p>
                    <p><strong>Matrícula:</strong> <?= $viatura['matricula'] ?></p>
                    <a href="detalhes_viatura.php?viatura_id=<?= $viatura['id'] ?>">Ver Detalhes</a>
                    <hr>
                <?php } ?>
            </div>

            <div class="chat">
                <h3>Chat</h3>
                <p>Aqui você pode conversar com motoristas e cobradores.</p>
                <a href="chat.php">Ir para o chat</a>
            </div>
        </div>
    </div>
</body>
</html>