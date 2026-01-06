<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $tipo_cliente = $_POST['tipo_cliente'] ?? '';
    $tipo_servico = $_POST['tipo_servico'] ?? '';

    if (!empty($nome) && !empty($tipo_cliente) && !empty($tipo_servico)) {
        if ($tipo_cliente === 'prioritario') {
            $_SESSION['filas']['prioritaria'][] = ['nome' => $nome, 'servico' => $tipo_servico];
        } else {
            $_SESSION['filas']['regular'][] = ['nome' => $nome, 'servico' => $tipo_servico];
        }
        $mensagem = "Cliente $nome adicionado à fila $tipo_cliente.";
    } else {
        $mensagem = "Por favor, preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Cliente</title>
    <link rel="stylesheet" href="estilos1.css">
</head>
<body>
    <div class="container">
        <h1>Adicionar Cliente à Fila</h1>
        <?php if (isset($mensagem)): ?>
            <p><?= $mensagem ?></p>
        <?php endif; ?>
        <form method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="tipo_cliente">Tipo de Cliente:</label>
            <select id="tipo_cliente" name="tipo_cliente" required>
                <option value="" disabled selected>Selecione...</option>
                <option value="prioritario">Prioritário</option>
                <option value="regular">Regular</option>
            </select>

            <label for="tipo_servico">Serviço:</label>
            <select id="tipo_servico" name="tipo_servico" required>
                <option value="" disabled selected>Selecione...</option>
                <option value="Atendimento">Atendimento</option>
                <option value="Deposito">Depósito</option>
            </select>

            <button type="submit">Adicionar</button>
        </form>
        <br>
        <br>
        <a href="index.php" class="voltar">Voltar ao Menu</a>
    </div>
</body>
</html>
