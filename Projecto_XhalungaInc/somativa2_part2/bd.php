<?php

$servidor = "127.0.0.1";
$utilizadorees = "root";
$senha = "root";
$db = "somativa2";



$conexao = mysqli_connect($servidor, $utilizadorees, $senha, $db, 3306);

if(!$conexao) {
    die("Conexao falhou: " . mysqli_connect_error());
    
}

?>