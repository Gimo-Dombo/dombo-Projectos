<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $endereco = $_POST['endereco'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];

    // Validação básica
    if (empty($nome) || empty($email)) {
        echo "Nome e email são obrigatórios.";
        exit;
    }

    // Verificar se o email já está cadastrado
    $query = "SELECT id FROM proprietarios WHERE email = '$email'";
    $result = $mysqli->query($query);
    if ($result->num_rows > 0) {
        echo "Email já cadastrado.";
        exit;
    }

    // Inserir novo proprietário
    $query = "INSERT INTO proprietarios (nome, endereco, telefone, email) VALUES ('$nome', '$endereco', '$telefone', '$email')";
    if ($mysqli->query($query) === TRUE) {
        echo "Proprietário cadastrado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
