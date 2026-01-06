<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<form action="" method ="post">

<p> Nome:  <input type="text" name="nome" required></p>
<p> Email: <input type="email" name="email" required></p>
<p> Senha: <input type="password" name="senha" required></p>
<p> Tipo: 
    <select name="tipo"> 
        <option value="funcionario"> Funcionario </option>
        <option value="gerente"> Gerente </option>
</select>
</p> <br>
<button type="submit"> Registrar </button>


</form>

<?php

// Sistema de login e registro   (register.php)

include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_BCRYPT);
    $tipo = $_POST['tipo'];

   // $stmt = $pdo -> prepare("INSERT INTO utilizadores (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
   $stmt = $mysqli -> prepare("INSERT INTO utilizadores (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
    $stmt -> execute([$nome, $email, $senha, $tipo]);

    echo "Utilizadores Registrados com sucesso!";

}


?>



</body>
</html>





