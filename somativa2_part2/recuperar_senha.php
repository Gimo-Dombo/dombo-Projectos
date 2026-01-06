<?php
session_start();
include("bd.php");

if($_SERVER['REQUEST_METHOD']=='POST'){
$email = $_POST['email'];

$sql = "SELECT * FROM utilizadores WHERE email = '$email'";
$result=$conexao->query($sql);

if($result->num_rows > 0) {

//Aquivocêpodeimplementaroenviodeemailcomumlinkpararedefinirasenha

echo"Um email foi enviado para redefinir sua senha.";
} else {

echo"Email não encontrado.";
}
}

?>

<!DOCTYPEhtml>
<htmllang="pt">
<head>
<metacharset="UTF-8">
<title> Recuperar Senha </title>

<?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
}

?>


</head>
<body>

<form method="POST" action= "recuperar_senha.php">

<input type = "email" name ="email" placeholder="Email" required>

<button type="submit"> Enviar </button>

</form>

<p> Se estas Registado faca <a href="login.php"> Login </a></p>
<p> Para novo Registo <a href="registo.php"> Registo </a></p>

<footer>
    <p> &copy; 2024   Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
    <a href="somativa2.php"> Somativa 2 </a>
</footer>

</body>
</html>
