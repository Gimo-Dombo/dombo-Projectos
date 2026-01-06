<?php
session_start();
if(!isset($_SESSION['utilizador_id'])){
header('Location: login.php');
exit();
}



if ($_SERVER['REQUEST_METHOD']=='POST'){

$titulo = $_POST['titulo'];
$descricao = $_POST['descricao'];
$utilizador_id= $_POST['utilizador_id'];

$sql = "INSERT INTO lista_tarefa (utilizador_id, titulo, descricao, completado) VALUES ('$utilizador_id', '$titulo', '$descricao', 0)";
$conexao->query($sql);
header('Location: index.php');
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

<footer>
    <p> &copy; 2024 Somativa 2  Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
</footer>

</body>
</html>
