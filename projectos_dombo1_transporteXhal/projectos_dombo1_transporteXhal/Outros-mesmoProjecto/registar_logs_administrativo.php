<?php

include 'db.php';
    
        function registrarLog($administrador_id, $acao) {
    global $mysqli;
    $sql = "INSERT INTO logs_administrativos (administrador_id, acao) VALUES ($administrador_id, '$acao')";
    mysqli_query($mysqli, $sql);
}

// Exemplo: Ao remover um usuário
$acao = "Removido o usuário com ID $usuario_id";
registrarLog($_SESSION['usuario_id'], $acao);

?>