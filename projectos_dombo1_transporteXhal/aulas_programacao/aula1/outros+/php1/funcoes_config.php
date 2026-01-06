<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

function obterConfiguracaoJornada($id_funcionario) {
    global $mysqli;
    $id_funcionario = intval($id_funcionario);

    $sql = "SELECT hora_inicio, hora_fim 
            FROM configuracoes_jornada 
            WHERE id_funcionario = $id_funcionario";
    
    $result = mysqli_query($mysqli, $sql);
    return mysqli_fetch_assoc($result);
}
?>
