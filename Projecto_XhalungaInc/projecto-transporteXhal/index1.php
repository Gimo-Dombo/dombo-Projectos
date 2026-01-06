<?php
session_start();
if (isset($_SESSION['categoria'])) {
    // Redireciona usuários logados
    switch ($_SESSION['categoria']) {
        case 'admin':
            header('Location: admin_dashboard.php');
            break;
        case 'motorista':
        case 'cobrador':
        case 'proprietario':
            header('Location: user_dashboard.php');
            break;
        case 'passageiro':
            header('Location: passenger_dashboard.php');
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Bem-vindo ao Sistema de Transporte</h1>
        <p>Faça login ou cadastre-se para acessar o sistema.</p>
        <a href="login.php" class="btn btn-primary">Login</a>
        <a href="register.php" class="btn btn-secondary">Cadastre-se</a>
    </div>
</body>
</html>