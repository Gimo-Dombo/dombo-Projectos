<?php
include 'db.php';
session_start();
//$userId = $_SESSION['id'];

if ($_SESSION['tipo_usuario'] === 'motorista' || $_SESSION['tipo_usuario'] === 'cobrador') {
    $sql = "SELECT tarefas.rota, tarefas.data_viagem, tarefas.hora_inicio, tarefas.hora_fim, tarefas.status, viaturas.matricula 
            FROM tarefas 
            JOIN viatutas ON tarefas.viatura_id = viaturas.id 
            WHERE tarefas.usuario_id"; // = $userId";
} elseif ($_SESSION['tipo_usuario'] === 'proprietario') {
    $sql = "SELECT tarefas.rota, tarefas.data_viagem, tarefas.hora_inicio, tarefas.hora_fim, tarefas.status, viaturas.matricula 
            FROM tarefas 
            JOIN viaturas ON tarefas.viatura_id = viaturas.id 
            WHERE viaturas.proprietario_id"; // = $userId";
}

$result = mysqli_query($mysqli, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas Agendadas</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Minhas Tarefas Agendadas</h1>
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
                    <td><?= $row['rota']; ?></td>
                    <td><?= $row['data_viagem']; ?></td>
                    <td><?= $row['hora_inicio']; ?></td>
                    <td><?= $row['hora_fim']; ?></td>
                    <td><?= $row['status']; ?></td>
                    <td><?= $row['placa']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>