<?php

$servidor = "localhost";
$utilizadorees = "root";
$senha = "";
$db = "xhalungainc";



$conexao = mysqli_connect($servidor, $utilizadorees, $senha, $db);

if(!$conexao) {
    die("Conexao falhou: " . mysqli_connect_error());
    
}

?>