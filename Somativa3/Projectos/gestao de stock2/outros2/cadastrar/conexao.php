<?php

$servidor = "localhost";
$utilizador = "root";
$senha = "";
$db = "cadastro";

$conexao = mysqli_connect($servidor, $utilizador, $senha, $db);

if(!$conexao) {
    die("Houve um erro: " . mysqli_connect_error());
    
}



?>