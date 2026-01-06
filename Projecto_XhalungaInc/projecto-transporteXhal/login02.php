<?php
session_start();

include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_utilizador = $_POST['nome_utilizador'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE nome_utilizador = '$nome_utilizador'";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($senha, $user['senha'])) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['nome_utilizador'] = $user['nome_utilizador'];
            $_SESSION['tipo'] = $user['tipo'];

            // Redireciona para o painel correto baseado no tipo de usuário
            switch ($user['tipo']) {
                case "proprietario":
                    header("Location: proprietario_dashboard.php");
                    break;
                case "motorista":
                    header("Location: motorista_dashboard.php");
                    break;
                case "cobrador":
                    header("Location: cobrador_dashboard.php");
                    break;
                case "passageiro":
                    header("Location: passageiro_dashboard.php");
                    break;
                default:
                    header("Location: dashboard_principal.php");
            }
            exit();
        } else {
            echo "Senha incorreta.";
        }
    } else {
        echo "Usuário não encontrado.";
    }
}
?>