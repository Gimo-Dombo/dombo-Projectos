<?php
session_start();
include("bd.php");

if($_SERVER['REQUEST_METHOD']=='POST'){
$nome_utilizador = $_POST['nome_utilizador'];
$senha = $_POST['senha'];

$sql="SELECT * FROM utilizadores WHERE nome_utilizador ='$nomeutilizador'";
$result=$conexao->query($sql);

if($result->num_rows>0){
$utilizador = $result->fetch_assoc();

if(password_verify($password, $utilizador['senha'])){

$_SESSION['utilizador_id'] = $utilizador['id'];
$_SESSION['categoria'] = $utilizador['categoria'];
     header('Location: dashboard.php');
} else {
echo"Senha incorreta.";
}
} else {
echo"Utilizador não encontrado.";
}
}
?>

<!DOCTYPEhtml>
<htmllang="pt">
<head>
<metacharset="UTF-8">
<title> Login </title>
<linkrel="stylesheet"href="styles.css">
</head>

<body>

<form method="POST"action="login.php">
<input type="text" name="nome_utilizador" placeholder="Nome do Utilizador" required>
<input type="password"name="senha" placeholder="Insira a senha" required>

<button type="submit"> Login </button>

</form>
</body>
</html>
