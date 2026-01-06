<?php
include 'database.php';
session_start();

/* if ($_SESSION['tipo'] !== 'passageiro') {
    header('Location: login22.php');
    exit();
}
*/

// Obter viagens disponíveis
$sqlViagens = "SELECT tarefas.rota, tarefas.data_viagem, tarefas.hora_inicio, tarefas.hora_fim, veiculos.placa 
               FROM tarefas 
               JOIN veiculos ON tarefas.veiculo_id = veiculos.id
               WHERE tarefas.status = 'Pendente'";
$viagensResult = mysqli_query($conn, $sqlViagens);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo129911.css">
    <title>Dashboard do Passageiro</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Dashboard do Passageiro</h1>

        <!-- Seção de Viagens Disponíveis -->
        <h2>Viagens Disponíveis</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Rota</th>
                    <th>Data</th>
                    <th>Início</th>
                    <th>Fim</th>
                    <th>Veículo</th>
                    <th>Reservar</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($viagensResult)): ?>
                    <tr>
                        <td><?= $row['rota']; ?></td>
                        <td><?= $row['data_viagem']; ?></td>
                        <td><?= $row['hora_inicio']; ?></td>
                        <td><?= $row['hora_fim']; ?></td>
                        <td><?= $row['placa']; ?></td>
                        <td><a href="reservar_viagem.php?id=<?= $row['id']; ?>" class="btn btn-success">Reservar</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>