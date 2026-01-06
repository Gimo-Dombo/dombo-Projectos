<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Coletando os dados do formulário
    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $bairro = $_POST['bairro'];
    $cidade = $_POST['cidade'];
    $nome_utilizador = $_POST['nome_utilizador'];
    $email = $_POST['email'];
    $tipo = $_POST['tipo'];
    $celular = $_POST['celular'];
    $data_nascimento = $_POST['data_nascimento'];
    $genero = $_POST['genero'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    // Inserir no banco de dados
    $sql = "INSERT INTO utilizadores (nome, apelido, bairro, cidade,nome_utilizador, email, celular, data_nascimento, genero, senha, tipo) 
            VALUES ('$nome', '$apelido', '$bairro', '$cidade', '$email', '$nome_utilizador', '$celular', '$data_nascimento', '$genero', '$senha', '$tipo')";
    
    if (mysqli_query($mysqli, $sql)) {
        echo "Cadastro realizado com sucesso!";
    } else {
        echo "Erro no cadastro.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Passageiro</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Cadastro de Passageiro</h1>
        <form action="registro.php" method="POST">
            <input type="text" name="nome" placeholder="Nome" required><br><br>
            <input type="text" name="apelido" placeholder="Apelido" required><br><br>
            <input type="text" name="bairro" placeholder="Bairro" required><br><br>
            <input type="text" name="cidade" placeholder="Cidade" required><br><br>
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="text" name="nome_utilizador" placeholder="Nome do Utilizador" required><br><br>
    <select name="tipo" id="tipo" placeholder="Usuario tipo:">
        <option value="motorista"> Motorista </option>
        <option value="cobrador"> Cobrador </option>
        <option value="passageiro"> Passageiro </option>
        <option value="admin"> Administrador </option>
        <option value="outros"> Outros </option>
    </select>
            
            <input type="text" name="celular" placeholder="Número de Celular" required><br><br>
            <input type="date" name="data_nascimento" required><br><br>
            <select name="genero" required>
                <option value="masculino">Masculino</option>
                <option value="feminino">Feminino</option>
                <option value="outros">Outros</option>
            </select><br><br>
            <input type="password" name="senha" placeholder="Senha" required><br><br>
            <input type="password" name="confirmar_senha" placeholder="Confirmar Senha" required><br><br>
            <button type="submit">Cadastrar</button>
        </form>
    </div>
</body>
</html>