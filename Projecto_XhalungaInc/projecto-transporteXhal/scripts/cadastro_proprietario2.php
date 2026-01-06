<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];

    $query = "INSERT INTO proprietarios (nome, email, telefone) VALUES ('$nome', '$email', '$telefone')";

    if ($conn->query($query) === TRUE) {
        echo "Proprietário cadastrado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
