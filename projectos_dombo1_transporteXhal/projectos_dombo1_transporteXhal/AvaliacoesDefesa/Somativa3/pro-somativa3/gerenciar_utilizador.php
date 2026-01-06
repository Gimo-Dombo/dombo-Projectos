<?php
/*
 session_start();
if($_SERVER['categoria'] != 'gerente') {
    header("Location: index.php");
    exit();
} */

include("bancoDadosConect.php");
session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $utilizador_id = $_POST['utilizador_id'];
    $acao =$_POST['acao'];
    
    if($acao == 'ativar') {
        $sql = "UPDATE utilizadores SET ativo = 1 WHERE id = $utilizador_id";

    } elseif($acao == 'desativar') {
        $sql = "UPDATE utilizadores  SET ativo = 0 WHERE id = $utilizador_id";

    } elseif ($acao == 'remover') {
        $sql = "DELETE FROM utilizadores WHERE id = $utilizador_id";
    }

    if($conexao->query($sql) === TRUE) {
        echo "Acao executado com sucesso ";
    } else {
        echo "Erro: " .$sql . "<br>" .$conexao->error;
    }
}

?>