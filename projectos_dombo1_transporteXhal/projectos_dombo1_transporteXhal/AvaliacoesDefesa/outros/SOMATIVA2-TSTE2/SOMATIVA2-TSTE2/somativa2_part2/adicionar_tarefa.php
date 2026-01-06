<?php
// session_start();
if(isset($_SESSION['utlizador_id'])){
header('Location: login.php');
exit();
}


include("bd.php");

if($_SERVER['REQUEST_METHOD']=='POST'){

$titulo = $_POST['titulo'];
$descricao = $_POST['descricao'];
$utilizador_id = $_POST['utilizador_id'];

$sql = "INSERT INTO lista_tarefa (utilizador_id, titulo, descricao, completado) VALUES ('$utilizador_id','$titulo','$descricao',0)";
if($conexao->query($sql) === TRUE) {
    header('Location: index.php');
} else {
    $error = "Erro ao adicionar a tarefa: " . $conexao-> error;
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

<form method="POST" action="adicionar_tarefa.php">

<input type="number" name="utilizador_id" placeholder="ID" required>

<input type="text" name="titulo" placeholder="Título" required>

<textarea name="descricao" placeholder="Descrição" required> </textarea>

<button type="submit"> Adicionar </button>

</form>
</body>
</html>
