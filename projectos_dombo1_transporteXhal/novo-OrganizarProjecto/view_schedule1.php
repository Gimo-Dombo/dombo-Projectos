<?php
include 'database.php';
session_start();

if (!in_array($_SESSION['tipo_usuario'], ['motorista', 'cobrador', 'proprietario'])) {
    header('Location: login22.php');
    exit();
}

$userId = $_SESSION['usuario_id'];

// Modificando a consulta SQL para incluir o JOIN com a tabela 'rota'
$sql = "SELECT t.rota_id, t.rota, t.hora_inicio, t.hora_fim, r.nome_rota, r.ponto_partida, r.ponto_destino
        FROM tarefas t
        JOIN rota r ON t.rota_id = r.id
        WHERE t.usuario_id = $userId";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo129911.css">
    <title>Agenda</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Minha Agenda</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID da Rota</th>
                    <th>Nome da Rota</th>  <!-- Exibindo o nome da rota -->
                    <th>Ponto de Partida</th> <!-- Exibindo o ponto de partida -->
                    <th> Terminal</th>
                    <th>Horário</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['rota_id']; ?></td>
                    <td><?= $row['nome_rota']; ?></td> <!-- Nome da Rota -->
                    <td><?= $row['ponto_partida']; ?></td> <!-- Ponto de Partida -->
                    <td><?= $row['ponto_destino']; ?></td> <!-- Ponto de Partida -->
                    <td><?= $row['hora_inicio']; ?> - <?= $row['hora_fim']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
