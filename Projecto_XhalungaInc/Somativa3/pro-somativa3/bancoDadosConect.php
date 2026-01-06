<?php

$servidor = "127.0.0.1";
$utilizador = "root";
$senha = "root";
$db = "ferragem_xhal";

// Criar Conexao
$conexao = new mysqli($servidor, $utilizador,$senha, $db, 3306);

// Verificar conexao
if($conexao->connect_error) {
    die("Conexao falhou: " . $conexao->connect_error);
}


?>