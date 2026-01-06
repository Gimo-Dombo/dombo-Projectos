<?php
// session_start();
/* if(isset($_SESSION['utlizador_id'])){
header('Location: login22.php');
exit();
}
*/


include("bd.php");

if($_SERVER['REQUEST_METHOD']=='POST'){

$titulo = $_POST['titulo'];
$descricao = $_POST['descricao'];
//$utilizador_id = $_SESSION['utilizador_id'];

$sql = "INSERT INTO lista_tarefa ( titulo, descricao,  completado) VALUES ('$titulo','$descricao', 0)";
if($conexao->query($sql) === TRUE) {
    header('Location: index22.php');
} else {
    $error = "Erro ao adicionar a tarefa: " . $mysqli-> error;
}

}
?>

<!DOCTYPEhtml>
<htmllang="pt">
<head>
<metacharset="UTF-8">
<title> AdicionarTarefa </title>
<?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
}
?>
</head>
<body>

<form method="POST" action="adicinar2_tarefa.php">
<input type="number" name="utilizador_id" placeholder="ID" required>
<input type="text" name="titulo" placeholder="Título" required>
<textarea name="descricao" placeholder="Descrição" required> </textarea>
<button type="submit"> Adicionar </button>
</form>

<div class="voltar">
    <a href="index.php"> Voltar </a>
</div>

<footer>
    <p> &copy; 2024 Somativa 2  Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
</footer>

</body>
</html>
