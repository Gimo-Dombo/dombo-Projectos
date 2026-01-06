<?php
session_start();
$historico = $_SESSION['historico'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico de Atendimentos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h1>Histórico de Atendimentos</h1>
        <ul>
            <?php foreach ($historico as $registro): ?>
                <li><?= $registro['nome'] ?> - <?= $registro['servico'] ?> - <?= $registro['tipo_cliente'] ?> - <?= $registro['data'] ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="index.php" class="voltar">Voltar</a>
    </div>
    <!-- Histórico de atendimentos -->
<?php if (isset($_POST['acao']) && $_POST['acao'] === 'visualizar_historico'): ?>
    <div class="historico">
        <h2>Histórico de Atendimentos</h2>
        
        <!-- Exibe os clientes prioritários primeiro -->
        <h3>Clientes Prioritários</h3>
        <ul>
            <?php foreach ($_SESSION['historico'] as $registro): ?>
                <?php if ($registro['tipo_cliente'] === 'prioritario'): ?>
                    <li><?= $registro['nome'] ?> - <?= $registro['servico'] ?> - <?= $registro['tipo_cliente'] ?> - <?= $registro['data'] ?></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>

        <!-- Exibe os clientes regulares depois -->
        <h3>Clientes Regulares</h3>
        <ul>
            <?php foreach ($_SESSION['historico'] as $registro): ?>
                <?php if ($registro['tipo_cliente'] === 'regular'): ?>
                    <li><?= $registro['nome'] ?> - <?= $registro['servico'] ?> - <?= $registro['tipo_cliente'] ?> - <?= $registro['data'] ?></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

</body>
</html>
