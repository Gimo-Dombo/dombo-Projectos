<?php

$servidor = "Localhost";
$utilizador = "root";
$senha = "";
$db = "ferragem_xhal";

// Criar Conexao
$conexao = new mysqli($servidor, $utilizador,$senha, $db);

// Verificar conexao
if($conexao->connect_error) {
    die("Conexao falhou: " . $conexao->connect_error);
}


?>