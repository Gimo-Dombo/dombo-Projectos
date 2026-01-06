<?php

// Sistema de login e registro   (login.php)

include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    //$stmt = $pdo -> prepare("SELECT * FROM utilizadores WHERE email = ?");
    $stmt = $mysqli -> prepare("SELECT * FROM utilizadores WHERE email = ?");
    $stmt -> execute([$email]);
    $utilizador = $stmt -> fetch();

    if($utilizador && password_verify($senha, $utilizador['senha'])) {

        session_start();
        $_SESSION['utilizador_id'] = $utilizador['id'];
        $_SESSION['tipo'] = $utilizador['tipo'];
        header("Location: gestao.php");
    } else {
        echo "Email ou Senha incorretos! ";
    }

}


?>

<form action="" method ="post">

<p> Email: <input type="email" name="email" required></p>
<p> Senha: <input type="password" name="senha" required></p>

<br>
<button type="submit"> Entrar </button>


</form>