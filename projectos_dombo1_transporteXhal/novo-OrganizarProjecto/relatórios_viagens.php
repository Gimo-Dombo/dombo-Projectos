<?php
include 'database.php';
session_start();

/* if ($_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit();
}
    */

// Contar viagens por motorista
$sqlRelatorio = "SELECT u.nome, COUNT(t.id) as total_viagens 
                 FROM tarefas t
                 JOIN usuarios u ON t.usuario_id = u.id
                 WHERE u.tipo_usuario = 'motorista'
                 GROUP BY u.id";
$relatorioResult = mysqli_query($conn, $sqlRelatorio);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo129911.css">
    <title>Relatório de Viagens por Motorista</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Relatório de Viagens por Motorista</h1>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Motorista</th>
                    <th>Total de Viagens</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($relatorio = mysqli_fetch_assoc($relatorioResult)): ?>
                    <tr>
                        <td><?= $relatorio['nome']; ?></td>
                        <td><?= $relatorio['total_viagens']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>