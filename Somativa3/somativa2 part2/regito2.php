<?php
session_start();
include("bd.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome_utilizador = $_POST['nome_utilizador'];
    $senha = $_POST['senha'];
    $senha_confirm = $_POST['senha_confirm'];

    if ($senha !== $senha_confirm) {
        $error = "As senhas não coincidem.";
    } elseif (!preg_match('/^(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}$/', $senha)) {
        $error = "A senha deve ter pelo menos 8 caracteres e incluir caracteres especiais.";
    } else {
        $hashed_password = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "INSERT INTO utilizadoress (nome_utilizador, senha) VALUES ('$nome_utilizador', '$hashed_password')";
        if ($conexao->query($sql) === TRUE) {
            header('Location: index.php');
        } else {
            $error = "Erro ao registrar: " . $conexao->error;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Registrar</title>
<?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
}

?>
</head>
<body>
<header>
<h1>Registrar</h1>
</header>

<div class="container">

<form method="POST" action="registo.php">

<input type="text" name="nome_utilizador" placeholder="Nome de Usuário" required>

<input type="password" name="senha" placeholder="Senha" required>

<input type="password" name="senha_confirm " placeholder="Confirmar Senha" required>

<button type="submit">Registrar</button>

</form>

<?php if (isset($error)): ?>

<p style="color: red;"><?php echo $error; ?></p>

<?php endif; ?>

<a href="index.php">Voltar ao Login</a>

</div>
<footer>
<p> &copy; 2024 Somativa 2 Gestao de Tarefas</p>
</footer>
</body>
</html>
