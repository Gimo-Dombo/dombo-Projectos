<?php
include 'database.php';
session_start();

/* if ($_SESSION['tipo_usuario'] !== 'motorista' && $_SESSION['tipo_usuario'] !== 'cobrador') {
    header('Location: login22.php');
    exit();
}
    */

// Obter tarefas do motorista/cobrador
$sqlTarefas = "SELECT tarefas.*, viaturas.matricula FROM tarefas 
               JOIN viaturas ON tarefas.viatura_id = viaturas.id 
               WHERE tarefas.usuario_id";  // = {$_SESSION['id']}";
$tarefasResult = mysqli_query($conn, $sqlTarefas);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo129911.css">
    <title>Dashboard do Motorista/Cobrador</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Dashboard do Motorista/Cobrador</h1>

        <!-- Seção de Tarefas -->
        <h2>Tarefas Agendadas</h2>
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
                <?php while ($row = mysqli_fetch_assoc($tarefasResult)): ?>
                    <tr>
                        <td><?= $row['rota']; ?></td>
                        <td><?= $row['data_viagem']; ?></td>
                        <td><?= $row['hora_inicio']; ?></td>
                        <td><?= $row['hora_fim']; ?></td>
                        <td><?= $row['status']; ?></td>
                        <td><?= $row['matricula']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>