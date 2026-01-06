<?php



include("bancoDadosConect.php");

session_start();

if($_SERVER['REQUEST_METHOD']=='POST'){
$nome_utilizador = $_POST['nome_utilizador'];
$senha = $_POST['senha'];

$sql="SELECT * FROM utilizadores WHERE nome_utilizador ='$nome_utilizador'";
$result=$conexao->query($sql);

if($result->num_rows>0){
$utilizador = $result->fetch_assoc();

if(password_verify($senha, $utilizador['senha'])){

$_SESSION['utilizador_id'] = $utilizador['id'];
$_SESSION['categoria'] = $utilizador['categoria'];
      
// Registar atividade
      $utilizador_id = $utilizador['id'];
      $sql = "INSERT INTO logs (utilizador_id, acao) VALUES ('$utilizador_id', 'Login do Utilizador')";
      $conexao->query($sql);

   if($utilizador['categoria'] == 'administrador') {
     header('Location: adminDashboard.php');
} elseif($utilizador['categoria'] == 'funcionario') {
     header("Location: funcionario_dashboard.php");
}  elseif($utilizador['categoria'] == 'gerente') {
     header("Location: gerente_dashboard.php");
} else {
echo "Senha incorreta.";
}
} else {
echo "Utilizador não encontrado.";
}
}
}
?>

<!DOCTYPEhtml>
<htmllang="pt">
<head>
<metacharset="UTF-8">
<title>Login</title>

<?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
}

?>

</head>

<body>

<form method="POST"action="index.php">
<input type="text" name="nome_utilizador" placeholder="Nome do Utilizador" required>
<input type="password" name="senha" placeholder="Insira a senha" required>

<button type="submit"> Login </button>
<br> <br>

<p class="botao"> Se nao estiver cadastrado <a href="registo23.php"> Registe -se </a></p>
<p class="botao"> Se esqueceu da sua senha <a href="recuperar_senha.php"> Clica</a></p>

</form>


</body>
</html>
