<?php
session_start();
$filas = $_SESSION['filas'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filas de Espera</title>
    <link rel="stylesheet" href="estilos3.css">
</head>
<body>
    <div class="container">
        <h1>Filas de Espera</h1>
        <div class="fila">
            <h2>Fila Prioritária</h2>
            <ul>
                <?php foreach ($filas['prioritaria'] as $cliente): ?>
                    <li><?= $cliente['nome'] ?> - <?= $cliente['servico'] ?></li>
                <?php endforeach; ?>
            </ul>

            <h2>Fila Regular</h2>
            <ul>
                <?php foreach ($filas['regular'] as $cliente): ?>
                    <li><?= $cliente['nome'] ?> - <?= $cliente['servico'] ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <a href="index.php" class="voltar">Voltar</a>
    </div>
</body>
</html>
