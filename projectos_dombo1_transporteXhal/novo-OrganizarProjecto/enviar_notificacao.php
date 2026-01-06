<?php
include 'database.php';
session_start();

// Enviar notificação
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioId = $_POST['usuario_id'];
    $mensagem = mysqli_real_escape_string($conn, $_POST['mensagem']);

    $sql = "INSERT INTO notificacoes (usuario_id, mensagem) VALUES ($usuarioId, '$mensagem')";
    if (mysqli_query($conn, $sql)) {
        echo "Notificação enviada com sucesso!";
    } else {
        echo "Erro ao enviar notificação.";
    }
}

// Buscar usuários para selecionar o destinatário
$sql = "SELECT id, nome FROM usuarios";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo12991.css">
    <title>Enviar Notificação</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Enviar Notificação</h1>
        <form action="" method="POST">
            <select name="usuario_id" class="form-select mb-3">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['nome']; ?></option>
                <?php endwhile; ?>
            </select>
            <textarea name="mensagem" class="form-control mb-3" placeholder="Digite a mensagem"></textarea>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
    </div>
</body>
</html>
