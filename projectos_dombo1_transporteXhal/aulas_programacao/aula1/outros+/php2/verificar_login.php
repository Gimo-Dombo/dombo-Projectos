<?php
session_start();
include __DIR__ . '/../php/conexao.php';

$email = $_POST['email'];
$senha = $_POST['senha'];

$res = $mysqli->query("SELECT * FROM usuarios WHERE email = '$email'");

if ($res->num_rows == 1) {
    $user = $res->fetch_assoc();
    if (password_verify($senha, $user['senha'])) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['nome'] = $user['nome'];
        $_SESSION['cargo'] = $user['cargo'];

        if ($user['cargo'] == 'gerente') {
            header("Location: gerente_dashboard.php");
        } else {
            header("Location: atendente_dashboard.php");
        }
        exit;
    }
}

echo "Email ou senha incorretos.";
?>
