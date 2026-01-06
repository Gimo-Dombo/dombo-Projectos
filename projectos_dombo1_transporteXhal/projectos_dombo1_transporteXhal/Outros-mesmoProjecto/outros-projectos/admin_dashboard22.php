<?php
session_start();

/* if ($_SESSION['tipo'] !== 'admin') {
    header('Location: login22.php');
    exit();
}
    */
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="estilos222.css">
</head>
<body>
    <header class="top-bar">
        <h1>Admin Dashboard</h1>
        <div class="user-info">
            <span>Bem-vindo, <?php echo $_SESSION['nome']; ?></span>
            <a href="logout.php">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <ul>
                <li><a href="admin_dashboard.php">Visão Geral</a></li>
                <li><a href="agendar_viagens.php">Agendar Viagens</a></li>
                <li><a href="associar_viatura.php">Associar Viatura</a></li>
                <li><a href="adesao_rota.php">Adesão à Rota</a></li>
                <li><a href="api_rota.php">API de Rotas</a></li>
                <li><a href="associacao_cobrador.php">Associação de Cobrador</a></li>
                <li><a href="associacao_motorista.php">Associação de Motorista</a></li>
            </ul>
        </aside>
        <main class="content">
            <h2>Bem-vindo ao Admin Dashboard</h2>
            <p>Selecione uma funcionalidade no menu à esquerda.</p>
        </main>
    </div>

    <script src="estilos22.js"></script>
</body>
</html>
