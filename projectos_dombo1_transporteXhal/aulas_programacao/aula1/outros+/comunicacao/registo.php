<?php
session_start();
include __DIR__ . '/../php/conexao.php'; // Caminho correto para conexão

/*if (isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
}

$error = '';   */

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verifica se todos os campos foram preenchidos
    if (empty($_POST['nome']) || empty($_POST['email']) || empty($_POST['senha']) || empty($_POST['confirmar_senha'])) {
        $error = "Todos os campos são obrigatórios!";
    } else {
        $nome = $mysqli->real_escape_string(trim($_POST['nome']));
        $email = $mysqli->real_escape_string(trim($_POST['email']));
        $senha = $_POST['senha'];
        $confirmar_senha = $_POST['confirmar_senha'];

        // Validação de formato de email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Email inválido!";
        } elseif ($senha !== $confirmar_senha) {
            $error = "As senhas não coincidem!";
        } else {
            // Verificar se email já existe
            $sql = "SELECT id FROM usuarios WHERE email = '$email'";
            $result = $mysqli->query($sql);

            if ($result->num_rows > 0) {
                $error = "Este email já está em uso!";
            } else {
                // Inserir novo usuário
                $hash_senha = password_hash($senha, PASSWORD_DEFAULT);
                $sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$hash_senha')";
                if ($mysqli->query($sql)) {
                    // Logar automaticamente
                    $_SESSION['usuario_id'] = $mysqli->insert_id;
                    $_SESSION['nome'] = $nome;
                    $_SESSION['foto_perfil'] = null;

                    header('Location: index2.php');
                    exit();
                } else {
                    $error = "Erro ao registrar: " . $mysqli->error;
                }
            }
        }
    }
}

include 'header1.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title text-center">Criar Conta</h3>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="nome" name="nome" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" class="form-control" id="senha" name="senha" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirmar_senha" class="form-label">Confirmar Senha</label>
                        <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Registrar</button>
                </form>
                <div class="text-center mt-3">
                    <a href="login.php">Já tem uma conta? Faça login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer1.php'; ?>