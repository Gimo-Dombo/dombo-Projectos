<?php
include('db.php');
session_start();
/* if (!in_array($_SESSION['tipo'], ['motorista', 'cobrador', 'proprietario'])) {
    header('Location: index.php');
    exit();
}
$isProprietario = $_SESSION['tipo'] === 'proprietario';    */
?> 
<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Usuário</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Bem-vindo, <?php echo ucfirst($_SESSION['categoria']); ?></h1>
        <div class="row">
            <div class="col-md-4">
                <a href="view_schedule.php" class="btn btn-primary w-100">Ver Agenda</a>
            </div>
            <div class="col-md-4">
                <a href="report_issue.php" class="btn btn-primary w-100">Reportar Problema</a>
            </div>
            <?php if ($isProprietario): ?>
            <div class="col-md-4">
                <a href="manage_vehicles.php" class="btn btn-danger w-100">Gerenciar Veículos</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>