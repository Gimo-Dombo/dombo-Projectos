<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $cidade = $_POST['cidade'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];

    // Validação básica
    if (empty($nome) || empty($email)) {
        echo "Nome e email são obrigatórios.";
        exit;
    }

    // Verificar se o email já está cadastrado
    $query = "SELECT id FROM proprietarios WHERE email = '$email'";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        echo "Email já cadastrado.";
        exit;
    }

    // Inserir novo proprietário
    $query = "INSERT INTO proprietarios (nome, cidade, telefone, email) VALUES ('$nome', '$cidade', '$telefone', '$email')";
    if ($conn->query($query) === TRUE) {
        echo "Proprietário cadastrado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
