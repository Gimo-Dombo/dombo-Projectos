<?php
require 'vendor/autoload.php';
use Sonata\GoogleAuthenticator\GoogleAuthenticator;
use Sonata\GoogleAuthenticator\GoogleQrUrl;

include('bd.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    $categoria = $_POST['categoria'];

    if ($senha !== $confirmar_senha) {
        die("As senhas não coincidem.");
    }

    $senha_hash = password_hash($senha, PASSWORD_BCRYPT);

    $g = new GoogleAuthenticator();
    $secret = $g->generateSecret();

    $sql = "INSERT INTO Usuarios (nome, email, senha, categoria, secret) VALUES ('$nome', '$email', '$senha_hash', '$categoria', '$secret')";

    if ($conexao->query($sql) === TRUE) {
        $qrCodeUrl = GoogleQrUrl::generate($email, $secret, 'GerenciamentoEstoque');
        echo "Usuário cadastrado com sucesso!<br>";
        echo "Escaneie este QR Code com o Google Authenticator: <br>";
        echo "<img src='$qrCodeUrl'>";
    } else {
        echo "Erro: " . $sql . "<br>" . $conexao->error;
    }
}

?>