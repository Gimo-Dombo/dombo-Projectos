<?php
session_start();

function gerarRelatorio() {
    $relatorio = ['Atendimento' => 0, 'Deposito' => 0];
    foreach ($_SESSION['historico'] as $registro) {
        $relatorio[$registro['servico']]++;
    }
    return $relatorio;
}

$relatorio = gerarRelatorio();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Atendimentos</title>
    <link rel="stylesheet" href="estilos3.css">
</head>
<body>
    <div class="container">
        <h1>Relatório de Atendimentos</h1>
        <p>Atendimentos: <?= $relatorio['Atendimento'] ?></p>
        <p>Depósitos: <?= $relatorio['Deposito'] ?></p>
        <a href="index.php" class="voltar">Voltar</a>
    </div>
</body>
</html>
