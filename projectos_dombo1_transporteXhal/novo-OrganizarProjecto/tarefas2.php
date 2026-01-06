<?php
include 'database.php';
session_start();

/* 
// Descomente se quiser restringir o acesso apenas a administradores
if ($_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit();
}
*/

// Obter todas as tarefas com os respectivos motoristas
$sqlTarefas = "SELECT 
                   tarefas.id, 
                   tarefas.rota, 
                   tarefas.data_viagem, 
                   tarefas.hora_inicio, 
                   tarefas.hora_fim, 
                   tarefas.status, 
                   usuarios.nome AS usuario_nome 
               FROM tarefas 
               LEFT JOIN usuarios ON tarefas.usuario_id = usuarios.id";

$tarefasResult = mysqli_query($conn, $sqlTarefas);

if (!$tarefasResult) {
    die("Erro ao buscar tarefas: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Tarefas</title>
    <link rel="stylesheet" href="estilo1200.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">   -->
</head>
<body>
    <div class="container mt-5">
        <h1>Gerenciar Tarefas</h1>

        <?php if (mysqli_num_rows($tarefasResult) > 0): ?>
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
                            <td><?= htmlspecialchars($tarefa['rota'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($tarefa['data_viagem'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($tarefa['hora_inicio'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($tarefa['hora_fim'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($tarefa['usuario_nome'] ?? 'Não atribuído'); ?></td>
                            <td><?= htmlspecialchars($tarefa['status'] ?? ''); ?></td>
                            <td>
                                <a href="editar_tarefa.php?id=<?= $tarefa['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="excluir_tarefa.php?id=<?= $tarefa['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir esta tarefa?');">Excluir</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center">Nenhuma tarefa encontrada.</p>
        <?php endif; ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
