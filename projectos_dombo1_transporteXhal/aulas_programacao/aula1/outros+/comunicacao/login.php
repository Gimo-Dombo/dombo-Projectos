<?php
session_start();
include __DIR__ . '/../php/conexao.php';

/* if (isset($_SESSION['usuario_id'])) {
    header('Location: index2.php');
    exit;
}

$error = '';    */

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Evita SQL injection
    $email = $mysqli->real_escape_string($email);

    // Consulta ao banco de dados
    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($senha, $user['senha'])) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['nome'] = $user['nome'];
            $_SESSION['foto_perfil'] = $user['foto_perfil'];

            header('Location: index2.php');
            exit;
        } else {
            $error = "Email ou senha incorretos!";
        }
    } else {
        $error = "Email ou senha incorretos!";
    }
}

include 'header1.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title text-center">Login</h3>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" class="form-control" id="senha" name="senha" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Entrar</button>
                </form>
                <div class="text-center mt-3">
                    <a href="registo.php">Criar uma conta</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer1.php'; ?>