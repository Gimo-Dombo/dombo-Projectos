<?php
include 'database.php';
session_start();

// Verificar se o usuário está logado e é proprietário
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}

// Verificar se o ID da tarefa foi fornecido e é válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID da tarefa inválido.");
}

$tarefa_id = (int)$_GET['id']; // Converter para inteiro

// Obter informações da tarefa com segurança
$sql = "SELECT * FROM tarefas WHERE id = '$tarefa_id'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Tarefa não encontrada.");
}

$tarefa = mysqli_fetch_assoc($result);

// Lista de valores válidos para o ENUM
$valores_validos = ['pendente', 'em progresso', 'concluída', 'cancelada'];

// Processar a alteração de status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['status']) || !in_array($_POST['status'], $valores_validos)) {
        $error = "Por favor, selecione um status válido.";
    } else {
        $status = mysqli_real_escape_string($conn, $_POST['status']);

        $sql_update = "UPDATE tarefas SET status = '$status' WHERE id = '$tarefa_id'";
        if (mysqli_query($conn, $sql_update)) {
            header('Location: admin_usuarios.php');
            exit();
        } else {
            $error = "Erro ao atualizar status: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Status da Tarefa</title>
    <link rel="stylesheet" href="estilo12991.css">
    <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">   -->
</head>
<body>
    <div class="container mt-5">
        <h1>Alterar Status da Tarefa</h1>

        <!-- Exibir mensagem de erro, se existir -->
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Formulário para alterar status -->
        <form action="" method="POST">
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="pendente" <?= $tarefa['status'] === 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                    <option value="em progresso" <?= $tarefa['status'] === 'em progresso' ? 'selected' : ''; ?>>Em Progresso</option>
                    <option value="concluída" <?= $tarefa['status'] === 'concluída' ? 'selected' : ''; ?>>Concluída</option>
                    <option value="cancelada" <?= $tarefa['status'] === 'cancelada' ? 'selected' : ''; ?>>Cancelada</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
