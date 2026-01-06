<?php
session_start();
include("bancoDadosConect.php");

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

$sql = "INSERT INTO utilizadores (nome, apelido, genero, categoria, nome_utilizador, senha, email, telefone) VALUES ('$nome', '$apelido', '$genero', '$categoria', '$nome_utilizador', '$hashed_password', '$email', '$telefone')";

if($conexao->query($sql) === TRUE) {

    // Registar a atividade de Registo
    $utilizador_id = $conexao->insert_id;

$sql = "INSERT INTO logs (utilizador_id, acao) VALUES ('$utilizador_id', 'Registo de Utilizadores')";
$conexao->query($sql);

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
 echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
}

?>


</head>
<body>

<h1> Registo de Trabalhadores </h1>

<form method="POST" action="registo23.php">

<input type="text" name="nome" placeholder="Nome" required>
<input type="text" name="apelido" placeholder="Apelido" required>

<select name="genero" required>
<option value="masculino"> Masculino </option>
<option value="femenino"> Feminino </option>
</select>
 
<select name="categoria" required>
<option value="administrador"> Administrador </option>
<option value="funcionario"> Funcionário </option>
<option value="gerente"> Gerente </option>
</select>

<input type="text" name="nome_utilizador" placeholder="Nome do Utilizador " required>
<input type="password" name="senha" placeholder="Senha" required>
<input type="password" name="senha_confirm" placeholder="ConfirmeaSenha" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="telefone" placeholder="Telefone" required>
<button type="submit"> Registar  </button>
<br> <br>

<p> Se estas Registado faca <a href="index.php"> Login </a></p>
</form>
 
<?php include("footer.php"); ?>


</body>
</html>
