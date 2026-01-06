<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

if (!function_exists('calcularHorasTrabalhadas')) {
    function calcularHorasTrabalhadas($id_funcionario, $data_inicio, $data_fim) {
        global $mysqli;
        $id_funcionario = intval($id_funcionario);
        $data_inicio = mysqli_real_escape_string($mysqli, $data_inicio);
        $data_fim = mysqli_real_escape_string($mysqli, $data_fim);

        $sql = "SELECT SUM(TIMESTAMPDIFF(SECOND, hora_entrada, hora_saida)) AS segundos 
                FROM presencas 
                WHERE id_funcionario = $id_funcionario 
                AND data BETWEEN '$data_inicio' AND '$data_fim'";
        
        $result = mysqli_query($mysqli, $sql);
        $row = mysqli_fetch_assoc($result);
        return round($row['segundos'] / 3600, 2);
    }
}
?>
