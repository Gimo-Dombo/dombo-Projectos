<?php
include 'db.php';
session_start();

// Redireciona usuários não autorizados
/*
if (!isset($_SESSION['tipo']) || ($_SESSION['tipo_usuario'] !== 'motorista' && $_SESSION['tipo_usuario'] !== 'proprietario')) {
    header('Location: login22.php');
    exit();
}
    */

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taskId = filter_input(INPUT_POST, 'task_id', FILTER_VALIDATE_INT);
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);

    if ($taskId && $status) {
        // Evitando SQL Injection com real_escape_string
        $taskId = $mysqli->real_escape_string($taskId);
        $status = $mysqli->real_escape_string($status);

        $sql = "UPDATE tarefas SET status = '$status' WHERE id = $taskId";
        if ($mysqli->query($sql)) {
            $message = "Status atualizado com sucesso!";
        } else {
            $message = "Erro ao atualizar o status: " . $mysqli->error;
        }
    } else {
        $message = "Dados inválidos. Por favor, tente novamente.";
    }
}

// Seleciona as tarefas do usuário
$userId = $mysqli->real_escape_string($_SESSION['user_id']);
$sql = "SELECT id, rota, data_viagem, hora_inicio, status FROM tarefas WHERE usuario_id = $userId";
$result = $mysqli->query($sql);

if (!$result) {
    die("Erro ao buscar tarefas: " . $mysqli->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Status da Tarefa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Alterar Status da Viagem</h1>

        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="task_id" class="form-label">Selecione a Viagem</label>
                <select name="task_id" id="task_id" class="form-select" required>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['id']); ?>">
                            <?= htmlspecialchars($row['rota']); ?> - <?= htmlspecialchars($row['data_viagem']); ?> (<?= htmlspecialchars($row['hora_inicio']); ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="status" class="form-label">Alterar Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="Pendente">Pendente</option>
                    <option value="Em andamento">Em andamento</option>
                    <option value="Concluída">Concluída</option>
                    <option value="Cancelada">Cancelada</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Atualizar Status</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>