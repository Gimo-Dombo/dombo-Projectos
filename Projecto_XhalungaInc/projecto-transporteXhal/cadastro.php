<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
$apelido = $_POST['apelido'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $tipo = $_POST['tipo'];

    $sql = "INSERT INTO usuarios (nome,apelido, email, senha, tipo) VALUES ('$nome', $apelido ,'$email', '$senha', '$tipo')";
    if ($mysqli->query($sql)) {
        echo "Usuário cadastrado com sucesso!";
    } else {
        echo "Erro: " . $mysqli->error;
    }
}
?>

<form method="post" action="">
    <input type="text" name="nome" placeholder="Nome" required>
 <input type="text" name="apelido" placeholder="Apelido" required>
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