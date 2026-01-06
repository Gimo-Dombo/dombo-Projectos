<?php
session_start();
include("bd.php");

if($_SERVER['REQUEST_METHOD']=='POST'){

$nome = $_POST['nome'];
$apelido = $_POST['apelido'];
$genero = $_POST['genero'];
$categoria = $_POST['categoria'];
$nome_utilizador = $_POST['nome_utilizador'];
$senha = $_POST['senha'];
$senha_confirm = $_POST['senha_confirm'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

if($senha !== $senha_confirm) {
echo"As senhas não coincidem.";
} else {
$hashed_password = password_hash($senha, PASSWORD_DEFAULT);

$sql="INSERT INTO utilizadores (nome, apelido, genero, categoria, nome_utilizador, senha, email, telefone) VALUES ('$nome', '$apelido', '$genero', '$categoria', '$nome_utilizador', '$hashed_password', '$email', '$telefone')";

if($conexao->query($sql) === TRUE) {
echo"Registo bem-sucedido.";
} else {
echo"Erro:".$conexao->error;
}
}
}
?>

<!DOCTYPEhtml>
<htmllang="pt">
<head>
<metacharset="UTF-8">
<title> Registro </title>

<?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
}

?>


</head>
<body>

<h2> Registo de Trabalhadores </h2>

<form method="POST" action="registo.php">

<input type="text" name="nome" placeholder="Nome" required>
<input type="text" name="apelido" placeholder="Apelido" required>

<select name="genero" required>
<option value="masculino"> Masculino </option>
<option value="femenino"> Feminino </option>
</select>
 
<select name="categoria" required>
<option value="administrador"> Administrador </option>
<option value="funcionario"> Funcionário </option>
</select>

<input type="text" name="nome_utilizador" placeholder="Nome do Utilizador " required>
<input type="password" name="senha" placeholder="Senha" required>
<input type="password" name="senha_confirm" placeholder="ConfirmeaSenha" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="telefone" placeholder="Telefone" required>
<button type="submit"> Registar  </button>
<br> <br>

<p> Se estas Registado faca <a href="login.php"> Login </a></p>
</form>

<footer>
    <p> &copy; 2024   Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
    <a href="somativa2.php"> Somativa 2 </a>
</footer>


</body>
</html>
