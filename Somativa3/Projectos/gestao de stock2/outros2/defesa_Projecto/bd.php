<?php

$servidor = "localhost";
$utilizador = "root";
$senha = "";
$bancoDeDados = "xhalunga";

$conexao = mysqli_connect($servidor, $utilizador, $senha, $bancoDeDados);

if(!$conexao) {
    die("Conexao falhou: " . mysqli_connect_error());
    
}

?>
