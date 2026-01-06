<?php
session_start();
if(!isset($_SESSION['utilizador_id'])){
header('Location: login.php');
exit();
}

include("bd.php");

$utilizador_id = $_SESSION['utilizador_id'];
$categoria = $_SESSION['categoria'];

if($categoria == 'administrador'){

$sql = "SELECT * FROM lista_tarefa";
} else {
$sql= "SELECT * FROM lista_tarefa WHERE utilizador_id = '$utilizador_id'";
}
$result=$conexao->query($sql);

?>

<!DOCTYPEhtml>
<htmllang="pt">
<head>
<metacharset="UTF-8">
<title>Dashboard</title>
<?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
}

?>

</head>

<body>

<header>


<h1> Bem-vindo, <?php echo $categoria; ?> </h1>

<nav>
<ul>

<li> <a href="logout.php"> Logout </a> </li>

</ul>
</nav>
</header>

<h2> Tarefas </h2>

<ul id ="lista-tarefa">

  <?php while($tarefa = $result->fetch_assoc()): ?>
<li data-id="<?php echo $tarefa['id']; ?>">

    <h3> <?php echo $tarefa['titulo']; ?> </h3>

<p ><?php echo $tarefa['descricao']; ?> </p>

<p> <?php echo $tarefa['completado'] ? 'Concluída' : 'Pendente'; ?> </p>

<?php if($categoria == 'administrador' || $tarefa['utilizador_id'] == $utilizador_id) : ?>

   <button type="submit" class="tarefa_editar"> <a href="editar2_tarefa.php ? id=<?php echo $tarefa['id']; ?>"> Editar </a> </button> <br> 

<button type="submit" class="delete-tarefa"> <a href="delete1_tarefa.php ? id = <?php echo $tarefa['id']; ?>"> Excluir </a> </button>

<?php endif; ?>

</li>
<?php endwhile; ?>

</ul>
<a href="adicinar2_tarefa.php"> Adicionar Tarefa </a>

<?php

$incluirScript = true;

   if($incluirScript) {
    echo "<script src='dashboard3.js'> </script";
   }

?>

</body>
</html>
