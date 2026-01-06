<?php
include 'db.php';
session_start();

/*
if ($_SESSION['tipo'] !== 'admin') {
    header('Location: index1.php');
    exit();
}
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tarefa_id']) && isset($_POST['motorista_id'])) {
    $tarefaId = $_POST['tarefa_id'];
    $motoristaId = $_POST['motorista_id'];

    // Atribuir tarefa ao motorista
    $sql = "UPDATE tarefas SET usuario_id = '$motoristaId' WHERE id";   //= '$tarefaId'";
    if (mysqli_query($mysqli, $sql)) {
        echo "Tarefa atribuída com sucesso!";
    } else {
        echo "Erro ao atribuir tarefa.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atribuir Viagem ao Motorista</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Atribuir Viagem ao Motorista</h1>
        <form action="atribuir_viagem.php" method="POST">
            <div class="form-group">
                <label for="tarefa_id">Selecione a Tarefa</label>
                <select name="tarefa_id" class="form-control" required>
                    <?php
                    // Obter todas as tarefas pendentes
                    $sqlTarefas = "SELECT * FROM tarefas WHERE status "; //= 'Pendente'";
                    $tarefasResult = mysqli_query($mysqli, $sqlTarefas);
                    while ($row = mysqli_fetch_assoc($tarefasResult)) {
                        echo "<option value='{$row['id']}'>Rota: {$row['rota']} | Data: {$row['data_viagem']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="motorista_id">Selecione o Motorista</label>
                <select name="motorista_id" class="form-control" required>
                    <?php
                    // Obter motoristas cadastrados
                    $sqlMotoristas = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'motorista'";
                    $motoristasResult = mysqli_query($mysqli, $sqlMotoristas);
                    while ($row = mysqli_fetch_assoc($motoristasResult)) {
                        echo "<option value='{$row['id']}'>Nome: {$row['nome']}</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Atribuir Viagem</button>
        </form>
    </div>
</body>
</html>