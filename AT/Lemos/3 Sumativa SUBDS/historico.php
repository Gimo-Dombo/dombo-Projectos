<?php
function inicializarHistorico() {
    if (!isset($_SESSION['historico'])) $_SESSION['historico'] = [];
}

function exibirHistorico() {
    return $_SESSION['historico'];
}

function gerarRelatorio() {
    $estatisticas = ['Atendimento' => 0, 'Depósito' => 0];

    foreach ($_SESSION['historico'] as $registro) {
        if (isset($estatisticas[$registro['tipo_servico']])) {
            $estatisticas[$registro['tipo_servico']]++;
        }
    }

    return $estatisticas;
}
?>
