<?php
session_start();

if ($_SESSION['tipo_usuario'] !== 'proprietario') {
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
    <link rel="stylesheet" href="estilo123.css">
</head>
<body>
    <header class="top-bar">
        <h1>Proprietário Dashboard</h1>
        <div class="user-info">
            <span>Bem-vindo, <?php echo $_SESSION['nome']; ?></span>
            <a href="logout.php">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <ul>
                <li><a href="proprietario_dashboardExp.php">Visão Geral</a></li>
                <li><a href="cadastro_viaturas.php"> Cadastrar Viaturas </a></li>
                <li><a href="cadastro_associar_cobrador.php"> Associar Viatura ao Cobrador </a></li>
                <li><a href="cadastro_associr_motorista.php"> Associar Viatura ao Motorista </a></li>
                <li><a href="api_rota.php">API de Rotas</a></li>
                <li><a href="associacao_cobrador.php">Associação de Cobrador</a></li>
                <li><a href="associacao_motorista.php">Associação de Motorista</a></li>
                <li><a href="motorista5.php"> Finalizar o Cadastro</a></li>
                <li><a href="dashboard_motorista1.php"> Meu Perfil </a></li>
            </ul>
        </aside>
        <main class="content">
            <h2>Bem-vindo ao Proprietário Dashboard</h2>
            <p>Selecione uma funcionalidade no menu à esquerda.</p>
        </main>
    </div>
</body>
</html>
