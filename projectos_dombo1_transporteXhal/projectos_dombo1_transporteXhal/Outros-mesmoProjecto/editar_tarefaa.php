<?php
include 'db.php';
session_start();

// Verificar se o ID da tarefa foi passado
if (!isset($_GET['id'])) {
    die("ID da tarefa não fornecido.");
}

$tarefaId = intval($_GET['id']);

// Verificar se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rota = $mysqli->real_escape_string($_POST['rota']);
    $data_viagem = $mysqli->real_escape_string($_POST['data_viagem']);
    $hora_inicio = $mysqli->real_escape_string($_POST['hora_inicio']);
    $hora_fim = $mysqli->real_escape_string($_POST['hora_fim']);
    $status = $mysqli->real_escape_string($_POST['status']);
    $viatura_id = intval($_POST['viatura_id']);
    $usuario_id = intval($_POST['usuario_id']);

    $sql = "UPDATE tarefas SET rota = '$rota', data_viagem = '$data_viagem', hora_inicio = '$hora_inicio', hora_fim = '$hora_fim', status = '$status', viatura_id = $viatura_id, usuario_id = $usuario_id WHERE id = $tarefaId";

    if ($mysqli->query($sql) === TRUE) {
        echo "Tarefa atualizada com sucesso.";
    } else {
        echo "Erro ao atualizar tarefa: " . $mysqli->error;
    }
    $mysqli->close();
    exit();
}

// Buscar informações da tarefa para exibir no formulário
$sql = "SELECT * FROM tarefas WHERE id = $tarefaId";
$result = $mysqli->query($sql);

if ($result->num_rows === 0) {
    die("Tarefa não encontrada.");
}

$tarefa = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarefa</title>
</head>
<body>
    <h1>Editar Tarefa</h1>
    <form method="POST">
        <label>Rota:</label>
        <input type="text" name="rota" value="<?= htmlspecialchars($tarefa['rota']); ?>" required>
        <br>
        <label>Data da Viagem:</label>
        <input type="date" name="data_viagem" value="<?= htmlspecialchars($tarefa['data_viagem']); ?>" required>
        <br>
        <label>Hora Início:</label>
        <input type="time" name="hora_inicio" value="<?= htmlspecialchars($tarefa['hora_inicio']); ?>" required>
        <br>
        <label>Hora Fim:</label>
        <input type="time" name="hora_fim" value="<?= htmlspecialchars($tarefa['hora_fim']); ?>" required>
        <br>
        <label>Status:</label>
        <select name="status" required>
            <option value="pendente" <?= $tarefa['status'] === 'pendente' ? 'selected' : ''; ?>>Pendente</option>
            <option value="em andamento" <?= $tarefa['status'] === 'em andamento' ? 'selected' : ''; ?>>Em Andamento</option>
            <option value="concluída" <?= $tarefa['status'] === 'concluída' ? 'selected' : ''; ?>>Concluída</option>
        </select>
        <br>
        <label>Veículo:</label>
        <input type="number" name="viatura_id" value="<?= htmlspecialchars($tarefa['viatura_id']); ?>" required>
        <br>
        <label>Motorista:</label>
        <input type="number" name="usuario_id" value="<?= htmlspecialchars($tarefa['usuario_id']); ?>" required>
        <br>
        <button type="submit">Salvar Alterações</button>
    </form>
</body>
</html>
