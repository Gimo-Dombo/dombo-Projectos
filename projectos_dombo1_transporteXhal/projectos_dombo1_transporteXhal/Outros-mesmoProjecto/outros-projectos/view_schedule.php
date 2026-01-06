<?php
include 'db.php';
session_start();
/*if (!in_array($_SESSION['tipo'], ['motorista', 'cobrador', 'proprietario'])) {
    header('Location: login22.php');
    exit();
}

*/

// $userId = $_SESSION['id'];
$sql = "SELECT rota_id, rota, hora_inicio, hora_fim FROM tarefas WHERE usuario_id"; // = $userId";
$result = mysqli_query($mysqli, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Minha Agenda</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID da Rota</th>
                    <th>Rota</th>
                    <th>Horário</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['rota_id']; ?></td>
                    <td><?= $row['rota']; ?></td>
                    <td><?= $row['hora_inicio']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>