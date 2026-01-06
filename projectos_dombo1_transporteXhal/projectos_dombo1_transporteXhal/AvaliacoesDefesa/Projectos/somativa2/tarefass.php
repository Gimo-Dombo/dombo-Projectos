<?php

include("bancoDados.php");
session_start();

if(!isset($_SESSION['utilizador_id'])) {
    header("Location: entrar.php");
    exit();
}

$utlizador_id = $_SESSION['utilizador_id'];
$categoria = $_SESSION['categoria'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];

    $sql = "INSERT INTO lista_tarefa (utilizador_id, titulo, descricao) VALUES ('$utlizador_id', '$titulo', '$descricao')";
    $conexao -> query($sql);
    
}

$tarefas = [];

if($categoria == "administrador") {
    $sql = "SELECT * FROM lista_tarefa";
    
} else {
    $sql = "SELECT * FROM lista_tarefa WHERE utilizador_id = '$utlizador_id'";

}

$result = $conexao->query($sql);

while ($row = $result->fetch_assoc()) {
    $tarefas[] = $row;
}


?>