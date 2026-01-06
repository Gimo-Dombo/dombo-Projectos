<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login22.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Transporte</title>
    <link rel="stylesheet" href="estilo123.css">
</head>
<body>
    <header class="top-bar">
        <h1>Sistema de Transporte</h1>
        <div class="user-info">
            <span>Bem-vindo, <?php echo $_SESSION['nome']; ?></span>
            <a href="logout.php">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <ul>
                <li><a href="admin_dashboard222.php">Admin Dashboard</a></li>
                <li><a href="cobrador_dashboard.php"> Cobrador </a></li>
                <li><a href="motorista_dashboard22.php"> Motorista </a></li>
                <li><a href="proprietario_dashboard22.php"> Proprietario </a></li>
                <li><a href="api_rota.php">API de Rotas</a></li>
                <li><a href="associacao_cobrador.php">Associação de Cobrador</a></li>
                <li><a href="associacao_motorista.php">Associação de Motorista</a></li>
            </ul>
        </aside>
        <main class="content">
            <h2>Bem-vindo ao Sistema de Transporte</h2>
            <p>Selecione uma funcionalidade no menu à esquerda.</p>
        </main>
    </div>
</body>
</html>
