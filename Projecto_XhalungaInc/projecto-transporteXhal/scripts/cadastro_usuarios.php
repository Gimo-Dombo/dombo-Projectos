<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_usuario = $_POST['tipo_usuario'];
    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
$cidade = $_POST['cidade'];
$bairro = $_POST['bairro'];
$celular = $_POST['celular'];
$data_nascimento = $_POST['data_nascimento'];
$genero = $_POST['genero'];
$nome_utilizador = $_POST['nome_utilizador'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $query = "INSERT INTO usuarios (tipo, nome, apelido, bairro, cidade, celular, data_nascimento, genero, nome_utilizador, email, senha) VALUES ('$tipo_usuario', '$nome', '$apelido', '$cidade', '$bairro', '$celular', '$data_nascimento', '$genero', '$nome_utilizador', '$email', '$senha')";

    if ($conn->query($query) === TRUE) {
        echo "Usuário cadastrado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
