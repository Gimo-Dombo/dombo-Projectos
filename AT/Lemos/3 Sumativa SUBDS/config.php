<?php
// Inicia a sessão
session_start();

// Função para inicializar as filas
function inicializarFilas() {
    if (!isset($_SESSION['fila_prioritaria'])) {
        $_SESSION['fila_prioritaria'] = [];
    }
    if (!isset($_SESSION['fila_regular'])) {
        $_SESSION['fila_regular'] = [];
    }
}

// Chama a função para inicializar as filas
inicializarFilas();

// Função para adicionar cliente à fila
function adicionarCliente($nome, $tipo) {
    // Valida o nome
    if (empty(trim($nome))) {
        return "Erro: O nome do cliente não pode estar vazio.";
    }

    // Valida o tipo de cliente
    $tiposValidos = ['prioritario', 'regular'];
    if (!in_array($tipo, $tiposValidos)) {
        return "Erro: Tipo de cliente inválido.";
    }

    // Adiciona o cliente à fila
    if ($tipo === 'prioritario') {
        $_SESSION['fila_prioritaria'][] = $nome;
    } else {
        $_SESSION['fila_regular'][] = $nome;
    }

    return "Cliente $nome adicionado à fila $tipo com sucesso.";
}

// Função para exibir as filas
function exibirFilas() {
    return [
        'prioritaria' => $_SESSION['fila_prioritaria'],
        'regular' => $_SESSION['fila_regular']
    ];
}
?>
