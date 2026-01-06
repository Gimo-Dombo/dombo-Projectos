<?php
session_start();

function atenderCliente() {
    // Inicializa a alternância e o contador de atendimentos
    if (!isset($_SESSION['alternancia'])) {
        $_SESSION['alternancia'] = 'prioritario'; // Começa pelos prioritários
    }
    if (!isset($_SESSION['contador_regular'])) {
        $_SESSION['contador_regular'] = 0; // Inicializa o contador de clientes regulares atendidos
    }

    if ($_SESSION['alternancia'] === 'prioritario' && !empty($_SESSION['filas']['prioritaria'])) {
        // Atende um cliente da fila prioritária
        $cliente = array_shift($_SESSION['filas']['prioritaria']);
        $_SESSION['historico'][] = [
            'nome' => $cliente['nome'],
            'servico' => $cliente['servico'],
            'tipo_cliente' => 'prioritario',
            'data' => date('Y-m-d H:i:s')
        ];
        $_SESSION['alternancia'] = 'regular'; // Alterna para regulares
        $_SESSION['contador_regular'] = 0; // Reseta o contador de clientes regulares
        return "Atendido cliente prioritário: {$cliente['nome']} para serviço {$cliente['servico']}.";
    }

    if ($_SESSION['alternancia'] === 'regular' && $_SESSION['contador_regular'] < 2 && !empty($_SESSION['filas']['regular'])) {
        // Atende um cliente da fila regular
        $cliente = array_shift($_SESSION['filas']['regular']);
        $_SESSION['historico'][] = [
            'nome' => $cliente['nome'],
            'servico' => $cliente['servico'],
            'tipo_cliente' => 'regular',
            'data' => date('Y-m-d H:i:s')
        ];
        $_SESSION['contador_regular']++; // Incrementa o contador de clientes regulares atendidos
        return "Atendido cliente regular: {$cliente['nome']} para serviço {$cliente['servico']}.";
    }

    if ($_SESSION['alternancia'] === 'regular' && $_SESSION['contador_regular'] >= 2) {
        // Após atender dois regulares, alterna para prioritários
        $_SESSION['alternancia'] = 'prioritario';
        return "Agora atendendo um cliente prioritário.";
    }

    // Caso não haja clientes na fila atual, alterna para a outra fila
    if ($_SESSION['alternancia'] === 'prioritario' && empty($_SESSION['filas']['prioritaria'])) {
        $_SESSION['alternancia'] = 'regular';
    } elseif ($_SESSION['alternancia'] === 'regular' && empty($_SESSION['filas']['regular'])) {
        $_SESSION['alternancia'] = 'prioritario';
    }

    return "Não há clientes para atender.";
}

// Chama a função para realizar o atendimento
$mensagem = atenderCliente();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atender Próximo Cliente</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h1>Atender Próximo Cliente</h1>
        <p class="message sucesso"><?= $mensagem ?></p>
        <a href="index.php" class="voltar">Voltar ao Menu</a>
    </div>
</body>
</html>
