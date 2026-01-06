<?php
session_start();
include 'php/conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $mysqli->real_escape_string($_POST['email']);
    $senha = $mysqli->real_escape_string($_POST['senha']);

    $query = "SELECT id, nome, cargo FROM usuarios WHERE email = '$email' AND senha = '$senha'";
    $resultado = $mysqli->query($query);

    if ($resultado->num_rows == 1) {
        $usuario = $resultado->fetch_assoc();

        $_SESSION['id_funcionario'] = $usuario['id'];
        $_SESSION['nome_funcionario'] = $usuario['nome'];
        $_SESSION['cargo_funcionario'] = $usuario['cargo'];

        header("Location: painel.php");
        exit;
    } else {
        echo "Email ou senha incorretos!";
    }
}
?>
