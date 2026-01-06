<?php
include 'db.php';
session_start();

// Verificar se o usuário é proprietário
/* if ($_SESSION['tipo'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}

// Verificar se o usuário está logado
if (!isset($_SESSION['utilizador_id'])) {
    header('Location: login22.php');
    exit();
}
    */

// Obter informações da tarefa
//$tarefa_id = $_GET['id'];
$sql = "SELECT * FROM tarefas WHERE id";  //= $tarefa_id";
$result = mysqli_query($mysqli, $sql);
$tarefa = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];

    $sql = "UPDATE tarefas SET status = '$status' WHERE id";   // = $tarefa_id";

    if (mysqli_query($mysqli, $sql)) {
        header('Location: proprietario_dashboard.php');
        exit();
    } else {
        $error = "Erro ao atualizar status: " . mysqli_error($mysqli);
    }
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
        <h1>Alterar Status da Tarefa</h1>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="pendente" <?= $tarefa['status'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                    <option value="em andamento" <?= $tarefa['status'] == 'em andamento' ? 'selected' : ''; ?>>Em Andamento</option>
                    <option value="concluída" <?= $tarefa['status'] == 'concluída' ? 'selected' : ''; ?>>Concluída</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
