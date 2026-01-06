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

<footer>
    <p> &copy; 2024 Somativa 2  Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
</footer>

</body>
</html>
