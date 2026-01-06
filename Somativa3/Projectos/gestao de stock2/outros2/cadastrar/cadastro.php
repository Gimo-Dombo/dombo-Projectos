<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   
<form action="" method="post">

<label for="nome"> Nome: </label>
<input type="text" name="nome" required> <br>

<label for="sobrenome"> Sobrenome: </label>
<input type="text" name="sobrenome"required> <br>

<label for="email"> E-mail: </label>
<input type="e-mail" name="email"required> <br>

<label for="senha"> Senha: </label>
<input type="password" name="senha" required>
 <br>
 <button type="submit"> Cadastrar</button>


</form>


<?php

include("conexao.php");

$nome = $_POST['nome'];
$sobrenome = $_POST['sobrenome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "INSERT INTO cadastrar (nome, sobrenome, email, senha) VALUES ('$nome', '$sobrenome', '$email', '$senha')";

if(mysqli_query($conexao, $sql)) {
    echo "Utilizador cadastrado com sucesso";
} else {
    echo " Erro: " . mysqli_connect_error($conexao);
}
mysqli_close($conexao);


?>

</body>
</html>