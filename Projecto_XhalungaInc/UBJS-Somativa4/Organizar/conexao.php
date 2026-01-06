<?php
function conectarBanco() {
    $host = '127.0.0.1';
    $usuario = 'root';
    $senha = 'root';
    $banco = 'SistemaAtendimentoBancario';

    $conexao = new mysqli($host, $usuario, $senha, $banco, 3306);

    if ($conexao->connect_error) {
        die("Erro na conexão: " . $conexao->connect_error);
    }
    return $conexao;
}
?>