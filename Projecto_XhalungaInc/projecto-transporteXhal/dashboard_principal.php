<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Principal</title>
    <link rel="stylesheet" href="estilos.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="sidebar">
        <ul>
            <li><a href="dashboard_principal.php">Início</a></li>
            <li><a href="perfil.php">Meu Perfil</a></li>
            <li><a href="viaturas.php">Viaturas</a></li>
            <li><a href="rotas.php">Rotas</a></li>
            <li><a href="logout.php">Sair</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header>
            <div class="navbar">
                <div class="logo">Sistema de Gestão</div>
                <div class="user-profile">
                    <img src="user_profile.jpg" alt="Perfil">
                    <span>Bem-vindo, Usuário!</span>
                </div>
            </div>
        </header>

        <div class="content">
            <h1>Bem-vindo ao Sistema</h1>
            <p>Escolha uma das opções no menu para começar.</p>
        </div>
    </div>

    <script src="scripts.js"></script>
</body>
</html>