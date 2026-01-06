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
<button type="submit"> Registar </button>

</form>
   
<?php

session_start();
include("configurar.php");

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $senha = $_POST['senha'];

    // Verificar se o utilizador existe
    $sql = "SELECT id FROM utilizadores WHERE nome = '$nome'";
    $result = $conexao -> query($sql);

    if($result->num_rows > 0) {
        echo "Nome ja Registado";
    } else {
        // hash da senha
        $hashed_password = password_hash($senha, PASSWORD_BCRYPT);

        // Inserir novo Utilizador no banco de dados 

        $sql = "INSERT INTO utilizadores (nome, senha) VALUES ('$nome', '$hashed_password')";

        if($conexao ->query($sql) === TRUE) {
            echo "Registado com sucesso.  Pode acessar <a href='login1.php'> Login </a>.";

        }else {
            echo "Erro: " . $sql . "<br>" . $conexao->error;
        }
    }
}



?>

</body>
</html>