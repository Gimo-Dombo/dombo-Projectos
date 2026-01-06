<?php
// Variável para controlar a ordem de atendimento
if (!isset($_SESSION['contador_regular'])) {
    $_SESSION['contador_regular'] = 0; // Contador para fila regular
}

function adicionarCliente($nome, $tipo_cliente, $tipo_servico) {
    if ($tipo_cliente === 'prioritario') {
        $_SESSION['filas']['prioritaria'][] = ['nome' => $nome, 'servico' => $tipo_servico];
    } else {
        $_SESSION['filas']['regular'][] = ['nome' => $nome, 'servico' => $tipo_servico];
    }
    return "Cliente $nome adicionado à fila $tipo_cliente.";
}

function atenderCliente() {
    // Prioritário primeiro, depois dois regulares
    if ($_SESSION['contador_regular'] < 2 && !empty($_SESSION['filas']['regular'])) {
        // Atende da fila regular
        $cliente = array_shift($_SESSION['filas']['regular']);
        $_SESSION['historico'][] = ['nome' => $cliente['nome'], 'servico' => $cliente['servico'], 'data' => date('Y-m-d H:i:s')];
        $_SESSION['contador_regular']++; // Incrementa contador regular
        return "Atendido cliente regular: {$cliente['nome']}.";
    } elseif (!empty($_SESSION['filas']['prioritaria'])) {
        // Atende da fila prioritária
        $cliente = array_shift($_SESSION['filas']['prioritaria']);
        $_SESSION['historico'][] = ['nome' => $cliente['nome'], 'servico' => $cliente['servico'], 'data' => date('Y-m-d H:i:s')];
        $_SESSION['contador_regular'] = 0; // Reseta o contador regular após atendimento prioritário
        return "Atendido cliente prioritário: {$cliente['nome']}.";
    }

    // Caso não tenha mais clientes
    if (empty($_SESSION['filas']['prioritaria']) && empty($_SESSION['filas']['regular'])) {
        return "Não há clientes na fila.";
    }

    return "Aguardando clientes para atendimento.";
}

function exibirFilas() {
    return $_SESSION['filas'] ?? ['prioritaria' => [], 'regular' => []];
}

function exibirHistorico() {
    return $_SESSION['historico'] ?? [];
}
?>
