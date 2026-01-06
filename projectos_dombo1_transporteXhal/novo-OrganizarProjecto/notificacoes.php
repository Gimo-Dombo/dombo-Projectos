<?php
include 'database.php';
session_start();

/* if (!isset($_SESSION['id'])) {
    header('Location: login22.php');
    exit();
}
    */

// Obter notificações do usuário
//  $usuarioId = $_SESSION['id'];
$sqlNotificacoes = "SELECT * FROM notificacoes WHERE usuario_id";  // = $usuarioId AND lida = 0 ORDER BY data_envio DESC";
$notificacoesResult = mysqli_query($conn, $sqlNotificacoes);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo129911.css">
    <title>Notificações</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Notificações</h1>

        <?php if (mysqli_num_rows($notificacoesResult) > 0): ?>
            <ul>
                <?php while ($row = mysqli_fetch_assoc($notificacoesResult)): ?>
                    <li>
                        <p><strong><?= $row['mensagem']; ?></strong></p>
                        <p><small><?= $row['data_envio']; ?></small></p>
                        <hr>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>Não há novas notificações.</p>
        <?php endif; ?>
    </div>
</body>
</html>