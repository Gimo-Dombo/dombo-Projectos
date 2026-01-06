<?php
include 'php/conexao.php'; // Inclui o arquivo de conexão com o banco de dados
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $username = $_POST['username'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $tipo = $_POST['tipo'];

    $mysqli->query("INSERT INTO usuarios (nome, username, senha, tipo)
                  VALUES ('$nome', '$username', '$senha', '$tipo')");
    echo "<script>alert('Usuário cadastrado com sucesso!');</script>";
}
?>

<h3>Cadastrar Usuário</h3>
<form method="post">
    <input type="text" name="nome" placeholder="Nome" required><br>
    <input type="text" name="username" placeholder="Usuário" required><br>
    <input type="password" name="senha" placeholder="Senha" required><br>
    <select name="tipo">
        <option value="funcionario">Funcionário</option>
        <option value="gerente">Gerente</option>
        <option value="administrador">Administrador</option>
    </select><br>
    <button type="submit">Cadastrar</button>
</form>
