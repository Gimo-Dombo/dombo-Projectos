<?php
session_start();
include("bancoDadosConect.php");

if($_SERVER['REQUEST_METHOD']=='POST'){

    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $genero = $_POST['genero'];
    $categoria = $_POST['categoria'];
    $nome_utilizador = $_POST['nome_utilizador'];
    $senha = $_POST['senha'];
    $senha_confirm = $_POST['senha_confirm'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];

    if($senha !== $senha_confirm) {
        echo "As senhas não coincidem.";
    } else {
        $hashed_password = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO utilizadores (nome, apelido, nome_utilizador, genero, categoria, senha, email, telefone)
         VALUES ('$nome', '$apelido', '$nome_utilizador', '$genero', '$categoria', '$hashed_password', '$email', '$telefone')";

        if(mysqli_query($conexao, $sql)) {
            echo "Registo bem-sucedido.";
        } else {
            echo "Erro: " . mysqli_error($conexao);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <?php
    $incluirEstilos = true;

    if($incluirEstilos) {
        echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
    }
    ?>
</head>
<body>
    <h1>Registo de Trabalhadores</h1>
    <form method="POST" action="registo23.php">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="text" name="apelido" placeholder="Apelido" required>
        <select name="genero" required>
            <option value="masculino">Masculino</option>
            <option value="femenino">Femenino</option>
        </select>
        <select name="categoria" required>
            <option value="administrador">Administrador</option>
            <option value="funcionario">Funcionário</option>
            <option value="gerente">Gerente</option>
        </select>
        <input type="text" name="nome_utilizador" placeholder="Nome do Utilizador" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <input type="password" name="senha_confirm" placeholder="Confirme a Senha" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="telefone" placeholder="Telefone" required>
        <button type="submit">Registar</button>
        <br><br>
        <p>Se estás registado faça <a href="index.php">Login</a></p>
    </form>
    <?php include("footer.php"); ?>
</body>
</html>
