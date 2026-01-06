<?php

include("bancoDadosConect.php");


if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome_utilizador_email = $_POST['nome_utilizador_ou_email'];
    $senha = $_POST['senha'];
    $categoia = $_POST['categoria'];

    $sql = "SELECT * FROM utilizadores WHERE nome_utilizador = '$nome_utilizador_email'";
    $result = mysqli_query($conexao, $sql);
    $utilizador = mysqli_fetch_assoc($result);

    

        if($utilizador && password_verify($senha, $utilizador['senha'])) {
            session_start();
            $_SESSION['utilizador_id'] = $utilizador['id'];
            $_SESSION['categoria'] = $utilizador['categoria'];
            header ("Location: menu_admin.php");
        } else {
            echo "Credenciais Invalidas. ";
        }
   
}

?>