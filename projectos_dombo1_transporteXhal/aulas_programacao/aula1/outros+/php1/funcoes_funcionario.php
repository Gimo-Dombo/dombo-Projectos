<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

function listarFuncionariosPorCargo($cargo) {
    global $mysqli;
    $cargo = mysqli_real_escape_string($mysqli, $cargo);

    $sql = "SELECT id, nome, email, cargo, salario_base 
            FROM usuarios 
            WHERE cargo = '$cargo'";
    
    return mysqli_query($mysqli, $sql);
}

function verificarPeriodoProbatorio($data_contratacao) {
    $data_atual = new DateTime();
    $contratacao = new DateTime($data_contratacao);
    $diferenca = $contratacao->diff($data_atual);
    return $diferenca->m < 3;
}
?>
