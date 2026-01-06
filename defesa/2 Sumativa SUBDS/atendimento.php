<?php
session_start();

// Certifique-se de que as variáveis de tipo de cliente e serviço estão corretamente definidas
$tipo_cliente = isset($_POST['tipo_cliente']) ? $_POST['tipo_cliente'] : 'regular';  // Default para 'regular'
$tipo_servico = isset($_POST['tipo_servico']) ? $_POST['tipo_servico'] : '';

// Verifica se os dados de entrada estão corretos
if (isset($_POST['acao']) && $_POST['acao'] === 'adicionar_cliente') {
    if (isset($_POST['nome']) && $_POST['nome'] !== '') {
        $nome = $_POST['nome'];

        // Adiciona cliente à fila correspondente
        if (!isset($_SESSION['filas'])) {
            $_SESSION['filas'] = ['prioritaria' => [], 'regular' => []];
        }

        // Adiciona cliente à fila correta
        if ($tipo_cliente === 'prioritario') {
            $_SESSION['filas']['prioritaria'][] = ['nome' => $nome, 'servico' => $tipo_servico];
        } else {
            $_SESSION['filas']['regular'][] = ['nome' => $nome, 'servico' => $tipo_servico];
        }

        echo "Cliente $nome foi adicionado à fila $tipo_cliente para o serviço $tipo_servico.";
    } else {
        echo "Erro: Nome do cliente não fornecido!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Atendimento</title>
    <link rel="stylesheet" href="estilos3.css">
</head>
<body>
    <h2>Atendimento de Clientes</h2>
    <form method="POST" action="atendimento.php">
        <label for="nome">Nome do Cliente:</label>
        <input type="text" name="nome" required><br>

        <label for="tipo_cliente">Tipo de Cliente:</label>
        <select name="tipo_cliente" required>
            <option value="regular">Regular</option>
            <option value="prioritario">Prioritário</option>
        </select><br>

        <label for="tipo_servico">Tipo de Serviço:</label>
        <select name="tipo_servico" required>
            <option value="Atendimento">Atendimento</option>
            <option value="Deposito">Depósito</option>
        </select><br>

        <button type="submit" name="acao" value="adicionar_cliente">Adicionar Cliente</button>
    </form>

    <h3>Fila de Atendimento</h3>
    <p><strong>Fila Prioritária:</strong></p>
    <ul>
        <?php
            if (isset($_SESSION['filas']['prioritaria'])) {
                foreach ($_SESSION['filas']['prioritaria'] as $cliente) {
                    echo "<li>" . $cliente['nome'] . " - " . $cliente['servico'] . "</li>";
                }
            }
        ?>
    </ul>
    <p><strong>Fila Regular:</strong></p>
    <ul>
        <?php
            if (isset($_SESSION['filas']['regular'])) {
                foreach ($_SESSION['filas']['regular'] as $cliente) {
                    echo "<li>" . $cliente['nome'] . " - " . $cliente['servico'] . "</li>";
                }
            }
        ?>
    </ul>
</body>
</html>

