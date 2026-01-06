<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_STRING);
    $nome_utilizador = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_STRING);

    if ($email && $senha) {
        $email = $mysqli->real_escape_string($email);

        $sql = "SELECT id, nome, senha,nome_utilizador, tipo_usuario FROM usuarios WHERE email = '$email'"; // OR nome_utilizador ='$nome_utilizador'";
        $result = $mysqli->query($sql);

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($senha, $user['senha'])) {
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['nome'] = $user['nome'];
                $_SESSION['tipo_usuario'] = $user['tipo_usuario'];

                // Redirecionar com base no tipo de usuário
                switch ($user['tipo_usuario']) {
                    case 'admin':
                        header('Location: admin_dashboard22.php');
                        break;
                    case 'passageiro':
                        header('Location: passageiro_dashboard22.php');
                        break;
                    case 'motorista':
                        header('Location: motorista_dashboard22.php');
                        break;
                    case 'proprietario':
                        header('Location: proprietario_dashboard22.php');
                        break;
                    default:
                        header('Location: index22.php');
                        break;
                }
                exit();
            } else {
                $error = "Senha incorreta.";
            }
        } else {
            $error = "E-mail não encontrado.";
        }
    } else {
        $error = "Por favor, preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Login</h1>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">E-mail ou  Nome do Utilizador</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" name="senha" id="senha" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>

        <div class="text-center mt-3">
            <a href="cadastro.php">Não tem uma conta? Cadastre-se</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
