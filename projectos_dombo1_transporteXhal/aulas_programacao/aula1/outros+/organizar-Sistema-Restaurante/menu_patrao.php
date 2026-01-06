<?php
include('funcoes_presenca.php');
include('funcoes_config.php');
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Patrão</title>
    <link rel="stylesheet" href="estilo7b.css">
</head>
<body>
    <div class="sidebar">
        <h2>Bem-vindo ao Dashboard</h2>
        <ul>
            <li><a href="#">Início</a></li>
            <li><a href="#">Configurações</a></li>
            <li><a href="#">Relatórios</a></li>
        </ul>
    </div>
    
    <div class="content">
        <div class="header">
            <h1>Dashboard do Patrão</h1>
            <p>Visualize as estatísticas de presença, horas extras e faltas</p>
        </div>

        <div class="card">
            <h2>Horas Trabalhadas do Mês</h2>
            <?php
            $funcionario_id = 1; // Exemplo de ID do funcionário
            echo "<p>" . horasTrabalhadasMes($funcionario_id) . " horas</p>";
            ?>
        </div>

        <div class="card">
            <h2>Faltas do Mês</h2>
            <?php
            echo "<p>" . faltasMes($funcionario_id) . " faltas</p>";
            ?>
        </div>

        <div class="card">
            <h2>Horas Extras</h2>
            <?php
            echo "<p>" . horasExtras($funcionario_id) . " horas extras</p>";
            ?>
        </div>

        <div class="card">
            <h2>Horas Noturnas</h2>
            <?php
            echo "<p>" . horasNoturnas($funcionario_id) . " horas noturnas</p>";
            ?>
        </div>
    </div>
</body>
</html>
