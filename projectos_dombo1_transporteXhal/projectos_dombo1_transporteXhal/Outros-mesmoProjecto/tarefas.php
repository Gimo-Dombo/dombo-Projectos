<?php
include 'db.php';
session_start();

/* if ($_SESSION['tipo'] !== 'admin') {
    header('Location: login.php');
    exit();
}
*/

// Obter todas as tarefas
$sqlTarefas = "SELECT t.id, t.rota, t.data_viagem, t.hora_inicio, t.hora_fim, t.status, u.nome as motorista
               FROM tarefas t
               JOIN usuarios u ON t.usuario_id = u.id";
$tarefasResult = mysqli_query($mysqli, $sqlTarefas);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Tarefas</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Gerenciar Tarefas</h1>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Rota</th>
                    <th>Data da Viagem</th>
                    <th>Início</th>
                    <th>Fim</th>
                    <th>Motorista</th>
                    <th>Status</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($tarefa = mysqli_fetch_assoc($tarefasResult)): ?>
                    <tr>
                        <td><?= $tarefa['rota']; ?></td>
                        <td><?= $tarefa['data_viagem']; ?></td>
                        <td><?= $tarefa['hora_inicio']; ?></td>
                        <td><?= $tarefa['hora_fim']; ?></td>
                        <td><?= $tarefa['motorista']; ?></td>
                        <td><?= $tarefa['status']; ?></td>
                        <td>
                            <a href="editar_tarefa.php?id=<?= $tarefa['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="excluir_tarefa.php?id=<?= $tarefa['id']; ?>" class="btn btn-danger btn-sm">Excluir</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>