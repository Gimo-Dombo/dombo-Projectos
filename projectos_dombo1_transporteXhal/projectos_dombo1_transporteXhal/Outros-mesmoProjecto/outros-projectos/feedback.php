<?php
include 'db.php';
session_start();

if ($_SESSION['tipo_usuario'] !== 'passageiro') {
    header('Location: login22.php');
    exit();
}
    

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tarefa_id']) && isset($_POST['avaliacao'])) {
    $usuarioId = $_SESSION['id'];
    $tarefaId = $_POST['tarefa_id'];
    $avaliacao = $_POST['avaliacao'];
    $comentario = $_POST['comentario'];

    // Inserir feedback no banco de dados
    $sql = "INSERT INTO feedback (usuario_id, tarefa_id, avaliacao, comentario) 
            VALUES ('$usuarioId', '$tarefaId', '$avaliacao', '$comentario')";
    
    if (mysqli_query($mysqli, $sql)) {
        echo "Feedback enviado com sucesso!";
    } else {
        echo "Erro ao enviar feedback.";
    }
}

// Obter as tarefas concluídas para o passageiro
$sqlTarefas = "SELECT  id, rota, data_viagem  FROM tarefas WHERE usuario_id"; // = {$_SESSION['id']}  AND status = 'Concluída'";
$tarefasResult = mysqli_query($mysqli, $sqlTarefas);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deixar Feedback</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Deixar Feedback</h1>

        <form action="feedback.php" method="POST">
            <div class="form-group">
                <label for="tarefa_id">Selecione a Tarefa</label>
                <select name="tarefa_id" class="form-control" required>
                    <?php while ($row = mysqli_fetch_assoc($tarefasResult)): ?>
<option value="<?= $row['id']; ?>"><?= $row['rota']; ?> - <?= $row['data_viagem']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="avaliacao">Avaliação (1 a 5 estrelas)</label>
                <select name="avaliacao" class="form-control" required>
                    <option value="1">1 Estrela</option>
                    <option value="2">2 Estrelas</option>
                    <option value="3">3 Estrelas</option>
                    <option value="4">4 Estrelas</option>
                    <option value="5">5 Estrelas</option>
                </select>
            </div>

            <div class="form-group">
                <label for="comentario">Comentário (Opcional)</label>
                <textarea name="comentario" class="form-control" rows="4" placeholder="Deixe seu comentário sobre a viagem..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Enviar Feedback</button>
        </form>
    </div>
</body>
</html>