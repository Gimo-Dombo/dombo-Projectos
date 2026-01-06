<?php
include 'db.php';
session_start();

$userId = $_SESSION['id'];
$sql = "SELECT mensagem, data_envio, lida FROM notificacoes WHERE usuario_id = $userId ORDER BY data_envio DESC";
$result = mysqli_query($mysqli, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Notificações</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Minhas Notificações</h1>
        <ul class="list-group">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <li class="list-group-item <?= $row['lida'] ? '' : 'list-group-item-warning'; ?>">
                <p><?= $row['mensagem']; ?></p>
                <small>Enviado em: <?= $row['data_envio']; ?></small>
            </li>
            <?php endwhile; ?>
        </ul>
    </div>
</body>
</html>