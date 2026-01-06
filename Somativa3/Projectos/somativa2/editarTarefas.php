<?php

include("bancoDados.php");
session_start();

if(!isset($_SESSION['utilizador_id'])) {

    header("Location: entrar.php");
    exit();
}

if($_SERVER["REQUEST_KMETHOD"] == "POST") {
    $tarefa_id = $_GET['id'];
    $data = json_decode(file_get_contents('php://input'), true);
    $titulo = $data['titulo'];
    $descricao = $data['descricao'];

    $sql = "SELECT ustilizador_id FROM lista_tarefa WHERE id='$tarefa_id'";
    $result = $conexao->query($sql);
    $tarefa = $result->fetch_assoc();

    if($tarefa['utilizador_id'] == $_SESSION['utilizador_id'] || $_SESSION['categoria'] == 'administrador') {

        $sql = "UPDATE lista_tarefa SET titulo = '$titulo', descricao = '$descricao' WHERE id = '$tarefa_id'";

        if($conexao->query($sql) === TRUE) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $conexao->error]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Nao autorizado']);
    }
}


?>