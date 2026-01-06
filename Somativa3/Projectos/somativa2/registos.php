<?php

include("bancoDados.php");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $nome_utilizador = $_POST['nome_utilizador'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $funcao = $_POST['funcao'];
    $categoria = $_POST['categoria'];
    $senha = $_POST['senha'];
    $senha_confirm = $_POST['senha_confirm'];

    if($senha !== $senha_confirm) {
        echo "As senhas nao coincidem. ";
    } else {
        $hashed_password = password_hash($senha, PASSWORD_BCRYPT);

        $sql = "INSERT INTO utilizadores (nome, apelido, nome_utilizador, email, telefone, funcao, categoria, senha, senha_confirm) VALUES ('$nome', '$apelido', '$nome_utilizador', '$email', '$telefone', '$funcao', '$categoria', '$senha', '$senha_confirm')";

        if($conexao->query($sql) === TRUE) {
      echo "Utilizador registado com sucesso! ";
        } else {
            echo "Erro ao registar o Utilizador: " . $conexao->error;
        }
    }
}

?>