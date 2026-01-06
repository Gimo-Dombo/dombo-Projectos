<?php
include 'db.php';
session_start();

/* if ($_SESSION['categoria'] !== 'admin') {
    header('Location: login22.php');
    exit();
}
    */

//$tarefaId = $_GET['id'];
$sqlTarefa = "SELECT * FROM tarefas WHERE id"; // = '$tarefaId'";
$tarefaResult = mysqli_query($mysqli, $sqlTarefa);
$tarefa = mysqli_fetch_assoc($tarefaResult);


// Obter todos os motoristas
$sqlMotoristas = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'motorista'";
$motoristasResult = mysqli_query($mysqli, $sqlMotoristas);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rota = $_POST['rota'];
    $data_viagem = $_POST['data_viagem'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fim = $_POST['hora_fim'];
    $usuario_id = $_POST['usuario_id']; // ID do motorista

    $sqlUpdate = "UPDATE tarefas SET rota = '$rota', data_viagem = '$data_viagem', hora_inicio = '$hora_inicio', hora_fim = '$hora_fim', usuario_id = '$usuario_id' WHERE id = '$tarefaId'";
    if (mysqli_query($mysqli, $sqlUpdate)) {
        echo "Tarefa atualizada com sucesso!";
        header('Location: tarefas2.php');
    } else {
        echo "Erro ao atualizar tarefa.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarefa</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Editar Tarefa</h1>

        <form action="editar_tarefa.php?id=<?= $tarefa['id']; ?>" method="POST">
            <div class="form-group">
                <label for="rota">Rota</label>
                <input type="text" name="rota" class="form-control" value="<?= $tarefa['rota']; ?>" required>
            </div>

            <div class="form-group">
                <label for="data_viagem">Data da Viagem</label>
                <input type="date" name="data_viagem" class="form-control" value="<?= $tarefa['data_viagem']; ?>" required>
            </div>

            <div class="form-group">
                <label for="hora_inicio">Hora de Início</label>
                <input type="time" name="hora_inicio" class="form-control" value="<?= $tarefa['hora_inicio']; ?>" required>
            </div>

            <div class="form-group">
                <label for="hora_fim">Hora de Término</label>
                <input type="time" name="hora_fim" class="form-control" value="<?= $tarefa['hora_fim']; ?>" required>
            </div>

            <div class="form-group">
                <label for="usuario_id">Motorista</label>
                <select name="usuario_id" class="form-control" required>
                    <?php while ($motorista = mysqli_fetch_assoc($motoristasResult)): ?>
                        <option value="<?= $motorista['id']; ?>" <?= $motorista['id'] == $tarefa['usuario_id'] ? 'selected' : ''; ?>><?= $motorista['nome']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Salvar Alterações</button>
        </form>
    </div>
</body>
</html>