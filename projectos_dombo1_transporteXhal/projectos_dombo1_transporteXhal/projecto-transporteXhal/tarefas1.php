<?php
include 'db.php';
session_start();

/* if ($_SESSION['tipo'] !== 'admin') {
    header('Location: login.php');
    exit();
}
*/
/*
if (!isset($_SESSION['user_id'])) {
    header('Location: login22.php');
    exit();
}
    */

// Obter todas as tarefas
$sqlTarefas = "SELECT id, rota, data_viagem, hora_inicio, hora_fim, status, nome as usuarios
               FROM tarefas 
               JOIN usuarios ON tarefas.usuario_id = usuarios.id";
$tarefasResult = mysqli_query($mysqli, $sqlTarefas);

if (!$tarefasResult) {
    die('Erro na consulta: ' . mysqli_error($mysqli));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Tarefas</title>
    <link rel="stylesheet" href="estilo123.css">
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
                        <td><?= htmlspecialchars($tarefa['rota']); ?></td>
                        <td><?= htmlspecialchars($tarefa['data_viagem']); ?></td>
                        <td><?= htmlspecialchars($tarefa['hora_inicio']); ?></td>
                        <td><?= htmlspecialchars($tarefa['hora_fim']); ?></td>
                        <td><?= htmlspecialchars($tarefa['motorista']); ?></td>
                        <td><?= htmlspecialchars($tarefa['status']); ?></td>
                        <td>
                            <a href="editar_tarefa.php?id=<?= $tarefa['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="excluir_tarefa.php?id=<?= $tarefa['id']; ?>" class="btn btn-danger btn-sm">Excluir</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div> <!-- Fechamento da div corrigido -->
</body>
</html>
