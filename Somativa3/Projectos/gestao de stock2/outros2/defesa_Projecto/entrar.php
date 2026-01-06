<?php
require 'vendor/autoload.php';
use Sonata\GoogleAuthenticator\GoogleAuthenticator;

include('bd.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $otp = $_POST['otp'];

    $sql = "SELECT * FROM Usuarios WHERE email='$email'";
    $result = $conexao->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        if (password_verify($senha, $row['senha'])) {
            $g = new GoogleAuthenticator();
            
            if ($g->checkCode($row['secreto'], $otp)) {
                session_start();
                $_SESSION['email'] = $email;
                $_SESSION['categoria'] = $row['categoria'];
                echo "Login bem-sucedido!";
               
                // Redirecionar para a página apropriada com base na categoria
                
                if ($row['categoria'] == 'administrador') {
                    header("Location: admin_dashboard.php");
                } elseif ($row['categoria'] == 'gerente') {
                    header("Location: gerente_dashboard.php");
                } else {
                    header("Location: funcionario_dashboard.php");
                }
            } else {
                echo "Código OTP inválido!";
            }
        } else {
            echo "Senha incorreta!";
        }
    } else {
        header("Location: cadastro_usuarios.php");
    }
}
?>
