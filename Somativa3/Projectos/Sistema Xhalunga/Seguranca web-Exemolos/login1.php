<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="" method="post">

<label for="nome"> Nome:</label>
<input type="text" name="nome" required>
<label for="senha"> Senha:</label>
<input type="password" name="senha" required>
<button type="submit"> Login </button>

</form>

<?php

session_start();
include("configurar.php");

if(!isset($_SESSION["login_attemps"])) {
    $_SESSION['login_attemps'] = 0;
}

if($_SESSION['login_attemps'] > 5) {
    die(" Too many login attemps. Please try again later");
}

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $senha = $_POST["senha"];

    $sql = "SELECT id, senha FROM utilizadores WHERE nome = '$nome'";
    $result = $conexao->query($sql);

    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if(password_verify($senha, $row['senha'])) {
            $_SESSION['utilizador_id'] = $row['id'];
            $_SESSION['login_attemps'] = 0;
            header("Location: dashboard.php");
        } else{
            $_SESSION['login_attemps']++;
            echo "Utilizador invalido ou Senha";
        } 
    } else {
        $_SESSION['login_attemps']++;
        echo "Utilizador ou Nome invalido ou Senha";

    }
}

?>

    
</body>
</html>