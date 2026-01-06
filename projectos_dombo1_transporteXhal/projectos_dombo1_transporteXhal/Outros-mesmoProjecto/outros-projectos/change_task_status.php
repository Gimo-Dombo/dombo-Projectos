<?php
include 'db.php';
session_start();
/* if ($_SESSION['tipo'] !== 'motorista' && $_SESSION['tipo'] !== 'proprietario') {
    header('Location: index1.php');
    exit();
}
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taskId = $_POST['task_id'];
    $status = $_POST['status'];

    $sql = "UPDATE tarefas SET status = '$status' WHERE id = $taskId";
    if (mysqli_query($mysqli, $sql)) {
        echo "Status atualizado com sucesso!";
    } else {
        echo "Erro ao atualizar o status.";
    }
}

$sql = "SELECT id, rota, data_viagem, hora_inicio, status FROM tarefas WHERE usuario_id";
$result = mysqli_query($mysqli, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Status da Tarefa</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Alterar Status da Viagem</h1>
        <form action="" method="POST">
            <select name="task_id" class="form-select mb-3">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <option value="<?= $row['id']; ?>"><?= $row['rota']; ?> - <?= $row['data_viagem']; ?> (<?= $row['hora_inicio']; ?>)</option>
                <?php endwhile; ?>
            </select>
<div class="form-group">
                <label for="status">Alterar Status</label>
                <select name="status" class="form-control" required>
                    <option value="Pendente">Pendente</option>
                    <option value="Em andamento">Em andamento</option>
                    <option value="Concluída">Concluída</option>
                    <option value="Cancelada">Cancelada</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Atualizar Status</button>
        </form>
    </div>
</body>
</html>