<?php

$servidor = "localhost";
$utilizador = "root";
$senha = "";
$bd = "somativa2";

$conexao = new mysqli($servidor, $utilizador, $senha, $bd);

if($conexao->connect_error) {
    die("Erro: " . $conexao->connect_error);
}


// Protecao de rotas 
// vamos garantir que apenas utilizadores autenticados possam acessar as paginas de gerenciamento de tarefas 


session_start();

function isLoggedIn() {
    return  isset($_SESSION['utilizador_id']);
}

function isAdmin() {
    return isset($_SESSION['categoria']) && $_SESSION['categoria'] === 'administrador';
}


?>