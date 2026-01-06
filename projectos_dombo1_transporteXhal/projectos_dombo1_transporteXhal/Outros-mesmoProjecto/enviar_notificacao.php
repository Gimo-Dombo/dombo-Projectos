<?php
include 'db.php';
session_start();

/* if ($_SESSION['categoria'] !== 'admin') {
    header('Location: index.php');
    exit();
}
    */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario_id']) && isset($_POST['mensagem'])) {
    $usuarioId = $_POST['usuario_id'];
    $mensagem = $_POST['mensagem'];

    // Inserir a notificação no banco de dados
    $sql = "INSERT INTO notificacoes (usuario_id, mensagem) VALUES ('$usuarioId', '$mensagem')";
    if (mysqli_query($mysqli, $sql)) {
        echo "Notificação enviada com sucesso!";
    } else {
        echo "Erro ao enviar a notificação.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar Notificação</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Enviar Notificação ao Usuário</h1>
        <form action="enviar_notificacao.php" method="POST">
            <div class="form-group">
                <label for="usuario_id">Usuário</label>
                <select name="usuario_id" class="form-control" required>
                    <?php
                    // Obter usuários cadastrados para enviar a notificação
                    $sqlUsuarios = "SELECT id, nome FROM usuarios";
                    $usuariosResult = mysqli_query($conn, $sqlUsuarios);
                    while ($row = mysqli_fetch_assoc($usuariosResult)) {
                        echo "<option value='{$row['id']}'>{$row['nome']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="mensagem">Mensagem</label>
                <textarea name="mensagem" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Enviar Notificação</button>
        </form>
    </div>
</body>
</html>