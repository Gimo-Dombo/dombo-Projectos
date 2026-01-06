<?php
include 'db.php';
session_start();

// Verificar se o usuário está logado e se a sessão contém o tipo de usuário
/*
if (!isset($_SESSION['tipo_usuario'])) {
    header('Location: login.php');
    exit();
}
    */

// Obter o ID do usuário da sessão
//$userId = $_SESSION['id'];

if ($_SESSION['tipo_usuario'] === 'motorista' || $_SESSION['tipo_usuario'] === 'cobrador') {
    $sql = "SELECT tarefas.rota, tarefas.data_viagem, tarefas.hora_inicio, tarefas.hora_fim, tarefas.status, viaturas.matricula 
            FROM tarefas 
            JOIN viaturas ON tarefas.viatura_id = viaturas.id 
            WHERE tarefas.usuario_id"; // = $userId";
} elseif ($_SESSION['tipo_usuario'] === 'proprietario') {
    $sql = "SELECT tarefas.rota, tarefas.data_viagem, tarefas.hora_inicio, tarefas.hora_fim, tarefas.status, viaturas.matricula 
            FROM tarefas 
            JOIN viaturas ON tarefas.viatura_id = viaturas.id 
            WHERE viaturas.proprietario_id ";  //= $userId";
} else {
    // Redirecionar usuários não autorizados
    header('Location: view_tasks.php');
    exit();
}

// Executar a consulta SQL
$result = mysqli_query($mysqli, $sql);

if (!$result) {
    die("Erro ao buscar tarefas: " . mysqli_error($mysqli));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas Agendadas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Minhas Tarefas Agendadas</h1>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Rota</th>
                        <th>Data</th>
                        <th>Início</th>
                        <th>Fim</th>
                        <th>Status</th>
                        <th>Veículo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['rota']); ?></td>
                            <td><?= htmlspecialchars($row['data_viagem']); ?></td>
                            <td><?= htmlspecialchars($row['hora_inicio']); ?></td>
                            <td><?= htmlspecialchars($row['hora_fim']); ?></td>
                            <td><?= htmlspecialchars($row['status']); ?></td>
                            <td><?= htmlspecialchars($row['matricula']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center">Nenhuma tarefa agendada encontrada.</p>
        <?php endif; ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
