<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php

$incluirEstilos = true;

   if($incluirEstilos) {
    echo "<link rel='stylesheet' type='text/css' href='menu2.css'>";
   }

?>
</head>
<body>

<h1> Registo de Trabalhadores </h1>

<form action="" method="post">

<label for="nome"> Nome: </label>
<input type="text" id="nome" name="nome" required>

<label for="apelido"> Apelido: </label>
<input type="text" id="apelido" name="apelido" required>

<label for="nomeUtilizador"> Nome do Utilizador: </label>
<input type="text" id="nomeUtilizador" name="nome_utilizador" required>

<label for="genero"> Genero: </label>
<select name="genero" id="genero">

<option value="masculino"> Masculino </option>
<option value="fenenino"> Femenino </option>


</select>

<label for="email"> Email: </label>
<input type="email" id="email"name="email" required> 

<label for="funcao"> Funcao: </label>
<input type="text" name="funcao" id="funcao" required>

<label for="categoria"> Categoria: </label>
<select name="categoria" id="categoria" required>

<option value="administrador"> Administrador </option>
<option value="gerente"> Gerente </option>
<option value="funcionario" default> Funcionario </option>

</select>


<label for="senha"> Senha: </label>
<input type="password" id="senha" name="senha" required>

<label for="senhaConfirm"> Confirmacao da Senha: </label>
<input type="password" name="senhaConfirm" id="senhaConfirm" required>

<button type="submit"> Registar </button>

</form>


<?php

include("bancoDadosConect.php");

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $nomeUtilizador = $_POST['nome_utilizador'];
    $genero = $_POST['genero'];
    $email = $_POST['email'];
    $funcao = $_POST['funcao'];
    $categoria = $_POST['categoria'];
    $senha = $_POST['senha'];
    $senhaConfirm = $_POST['senhaConfirm'];

    // verificar senhas se coincidem
    if($senha != $senhaConfirm) {
        die("As Senhas nao coincidem.");
    }

    // Verificar se o utilizador existe 
    $sql = "SELECT id FROM utilizadores nome_utilizador = '$nomeUtilizador' OR '$email'";
    $result = $conexao->query($sql);

    if($result->num_rows > 0) {
        die("Nome do Utilizador ou email ja esta em uso.");
    } else {
        //hash da senha 
        $hashed_password = password_hash($senha, PASSWORD_BCRYPT);
    

    $sql = "INSERT INTO utilizadores (nome, apelido, nome_utilizador, genero, email, funcao, categoria, senha, senha_confirm)
     VALUES ('$nome', '$apelido','$nomeUtilizador', '$genero', '$email', '$funcao', '$categoria', '$senha', '$senhaConfirm')";

     if($conexao->query($sql) === TRUE) {
        echo "Utilizador cadastrado com sucesso!";
     } else{
        echo "Erro: " . $sql . "<br>" .$conexao->error;
     }
}

}
?>



</body>
</html>