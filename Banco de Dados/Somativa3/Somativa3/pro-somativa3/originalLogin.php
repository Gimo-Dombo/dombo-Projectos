<?php

include("bancoDados.php");


if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome_utilizador_email = $_POST['nome_utilizador_ou_email'];
    $senha = $_POST['senha'];
    $categoia = $_POST['categoria'];

    $sql = "SELECT id, categoria, senha FROM utilizadores WHERE nome_utilizador = '$nome_utilizador_email' OR email = '$nome_utilizador_email'";
    $result = $conexao -> query($sql);

    if($result -> num_rows > 0) {
        $row = $result->fetch_assoc();

        if(password_verify($senha, $row['senha'])) {
            $_SESSION['utilizador_id'] = $row['id'];
            $_SESSION['categoria'] = $row['categoria'];
            header ("Location: somativaMenu.php");
        } else {
            echo "Credenciais Invalidas. ";
        }
    } else {
        echo "Credenciais Invalidas. ";
    }
}

?>