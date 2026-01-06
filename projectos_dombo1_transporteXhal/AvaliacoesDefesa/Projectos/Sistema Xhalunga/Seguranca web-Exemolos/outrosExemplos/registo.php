<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .formularioLogin{
            border: 1px solid blue;
            
            text-align: center;
            width: 60%;
            margin: auto;
            padding: 10%;

        }
        input, select{
            border: 1px solid blue;
            width: 60%;
        }


    </style>
</head>
<body>
    <div class="formularioLogin">
    <form action="" method="post">

    <h2> Registo de Trabalhador </h2>

    <label for="nome"> Nome: </label>
    <input type="text" name="nome" id="nome" placeholder="Digite seu Nome" required> <br> <br>
    <label for="apelido"> Apelido: </label>
    <input type="text" name="apelido" id="aplido" placeholder="Seu Apelido" required> <br> <br>
    <label for="email"> Email: </label>
    <input type="email" name="email" id="email" placeholder="registo@gmail.com" required> <br> <br>
    <label for="categoria"> Categoria: </label>
    <select name="categoria" id="categoria">

    <option value="gerente"> Gerente </option>
    <option value="funcionario"> Funcionario</option>

    </select> <br> <br>

    <label for="senha"> Senha: </label>
    <input type="password" name="senha" id="senha" placeholder="Insira a sua Senha" required><br> <br>
    <label for="senhaConfirm"> Confirmacao  da Senha </label>
    <input type="password" name="senhaConfirm" id="senhaConfirm" placeholder="Confirma a Senha" required> <br> <br>

    <button type="submit"> Registar </button>

    </form>

</div>

<?php


/*
if($_SERVER['METHOD_REQUEST'] == 'POST') {

    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $email = $_POST['email'];
    $categoria = $_POST['categoria'];
    $senha = password_hash($_POST['senha'] PASSWORD_BCRYPT);
    $senhaConfirm = password_hash($_POST['senhaConfirm'] PASSWORD_BCRYPT);



    $sql = "INSERT INTO utilizadores (nome, apelido, email, categoria, senha, senha_confirm)
     VALUES ('$nome', '$apelido', '$email', '$categoria', '$senha', '$senhaConfirm')";

     $result = $conexao->query($sql);

     if($result->num_rows > 0) {
        echo "Nome ja Registado";
    } else {
        // hash da senha
        $hashed_password = password_hash($senha, PASSWORD_BCRYPT);


}
        */


?>

</body>
</html>