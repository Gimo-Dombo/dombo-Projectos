<?php
session_start();
include('db.php');

// Verifique se o usuário está logado e é um passageiro
/* if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] != 'passageiro') {
    header('Location: login.php');
    exit();
}
*/

$user_id = $_SESSION['user_id'];

// Consulta para obter as informações do passageiro
$sql = "SELECT * FROM usuarios"; // WHERE id = $user_id";
$result = $mysqli->query($sql);
$passageiro = $result->fetch_assoc();

// Consulta para obter as viaturas disponíveis para o passageiro
$sql_viaturas = "SELECT * FROM viaturas WHERE disponibilidade = 'disponivel'";
$result_viaturas = $mysqli->query($sql_viaturas);

// Consulta para obter o histórico de viagens do passageiro
$sql_viagens = "SELECT * FROM viagens WHERE passageiro_id = $user_id";
$result_viagens = $mysqli->query($sql_viagens);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Passageiro</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <!-- Navegação lateral -->
            <ul>
                <li><a href="passageiro_dashboard.php">Início</a></li>
                <li><a href="viaturas_disponiveis.php">Viaturas Disponíveis</a></li>
                <li><a href="historico_viagens.php">Histórico de Viagens</a></li>
                <li><a href="chat.php">Chat</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h2>Dashboard do Passageiro</h2>

            <div class="perfil">
                <h3>Perfil do Passageiro</h3>
                <img src="<?= $passageiro['foto_perfil'] ?>" alt="Foto do Passageiro">
                <p><strong>Nome:</strong> <?= $passageiro['nome'] ?> <?= $passageiro['apelido'] ?></p>
                <p><strong>Cidade:</strong> <?= $passageiro['cidade'] ?>, <?= $passageiro['bairro'] ?></p>
            </div>

            <div class="viaturas">
                <h3>Viaturas Disponíveis</h3>
                <?php while ($viatura = $result_viaturas->fetch_assoc()) { ?>
                    <p><strong>Modelo:</strong> <?= $viatura['modelo'] ?></p>
                    <p><strong>Tipo:</strong> <?= $viatura['tipo'] ?></p>
                    <a href="detalhes_viatura.php?viatura_id=<?= $viatura['id'] ?>">Ver Detalhes</a>
                    <hr>
                <?php } ?>
            </div>

            <div class="historico">
                <h3>Histórico de Viagens</h3>
                <?php while ($viagem = $result_viagens->fetch_assoc()) { ?>
                    <p><strong>Data:</strong> <?= $viagem['data_viagem'] ?></p>
                    <p><strong>Partida:</strong> <?= $viagem['partida'] ?></p>
                    <p><strong>Destino:</strong> <?= $viagem['destino'] ?></p>
                    <hr>
                <?php } ?>
            </div>

            <div class="chat">
                <h3>Chat</h3>
                <p>Aqui você pode conversar com motoristas e outros passageiros.</p>
                <a href="chat.php">Ir para o chat</a>
            </div>
        </div>
    </div>
</body>
</html>