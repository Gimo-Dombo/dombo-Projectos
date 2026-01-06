<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];

    $query = "INSERT INTO proprietarios (nome, email, telefone) VALUES ('$nome', '$email', '$telefone')";

    if ($mysqli->query($query) === TRUE) {
        echo "Proprietário cadastrado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
