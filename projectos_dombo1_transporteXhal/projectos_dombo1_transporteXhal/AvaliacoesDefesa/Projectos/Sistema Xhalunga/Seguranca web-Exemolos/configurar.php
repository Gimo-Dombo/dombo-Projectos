<?php

$servidor ="localhost";
$utilizadorPr = "root";
$senha = "";
$bancoDeDados = "seguranca_web";

$conexao = new mysqli($servidor, $utilizadorPr, $senha, $bancoDeDados);

// verificar conexao
if($conexao->connect_error) {
    die("Erro de Conexao: " . $conexao->connect_error);
}


?>