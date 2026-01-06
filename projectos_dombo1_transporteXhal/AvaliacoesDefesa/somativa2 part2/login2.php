<?php
session_start();
include("bd.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome_utilizador = $_POST['nome_utilizador'];
    $senha = $_POST['senha'];

    if (!preg_match('/^(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}$/', $password)) {
        $error = "A senha deve ter pelo menos 8 caracteres e incluir caracteres especiais.";
    } else {
        $sql = "SELECT * FROM utilizadores  WHERE nome_utilizador ='$nome_utilizador'";
        $result = $conexao->query($sql);

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($senha, $utilizador['utilizador'])) {
                $_SESSION['utilizadorr_id'] = $utilizador['id'];
                $_SESSION['categoria'] = $utilizador['categoria'];
                if ($user['categoria'] == 'administrador') {
                    header('Location: admin_dashboard.php');
                } else {
                    header('Location: dashboard.php');
                }
            } else {
                $error = "Senha incorreta.";
            }
        } else {
            $error = "Usuário não encontrado.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Login</title>
<?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
}

?>

</head>
<body>
<header>

<h1>Login</h1>
</header>

<div class="container">

<form method="POST" action="index.php">
<input type="text" name="nome_utilizador" placeholder="Nome de Usuário" required>

<input type="password" name="senha" placeholder="Senha" required>

<button type="submit">Login</button>
</form>
<?php if (isset($error)): ?>

<p style="color: red;"><?php echo $error; ?></p>

<?php endif; ?>
<a href="regito2.php">Registrar</a>
<a href="recuperar_senha.php">Esqueceu a senha?</a>
</div>
<footer>

<p> &copy; 2024 Task Manager</p>
</footer>
</body>
</html>
