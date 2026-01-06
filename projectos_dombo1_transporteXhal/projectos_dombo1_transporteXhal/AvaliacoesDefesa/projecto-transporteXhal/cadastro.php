<?php
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $tipo = $_POST['tipo'];

    $sql = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES ('$nome', '$email', '$senha', '$tipo')";
    if ($mysqli->query($sql)) {
        echo "Usuário cadastrado com sucesso!";
    } else {
        echo "Erro: " . $mysqli->error;
    }
}
?>

<form method="post" action="">
    <input type="text" name="nome" placeholder="Nome" required>
    <input type="email" name="email" placeholder="E-mail" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <select name="tipo" required>
        <option value="motorista">Motorista</option>
        <option value="cobrador">Cobrador</option>
        <option value="passageiro">Passageiro</option>
        <option value="proprietario">Proprietário</option>
    </select>
    <button type="submit">Cadastrar</button>
</form>