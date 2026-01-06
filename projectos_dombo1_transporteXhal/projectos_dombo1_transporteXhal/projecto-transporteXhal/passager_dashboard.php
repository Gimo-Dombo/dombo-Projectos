<?php
session_start();
/* if ($_SESSION['tipo'] !== 'passageiro') {
    header('Location: login22.php');
    exit();
}
    */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Passageiro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Bem-vindo, Passageiro</h1>
        <div class="row">
            <div class="col-md-4">
                <a href="book_ticket.php" class="btn btn-primary w-100">Comprar Bilhete</a>
            </div>
            <div class="col-md-4">
                <a href="view_routes.php" class="btn btn-primary w-100">Ver Rotas</a>
            </div>
            <div class="col-md-4">
                <a href="profile.php" class="btn btn-primary w-100">Meu Perfil</a>
            </div>
        </div>
    </div>
            
   
    });
});   
</body>
</html>