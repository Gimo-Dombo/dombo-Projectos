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

$sql = "SELECT lista_tarefa . *, utilizadores.nome_utilizador FROM lista_tarefa JOIN utilizadores ON lista_tarefa.utilizador_id = utilizadores.id";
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
 echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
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

<ul id ="task-list">

  <?php while($tarefa = $result->fetch_assoc()): ?>
<li data-id="<?php echo $tarefa['id']; ?>">

    <h3> <?php echo $tarefa['titulo']; ?> </h3>

<p ><?php echo $tarefa['descricao']; ?> </p>
<p> <?php echo $tarefa['completado'] ? 'Concluída' : 'Pendente'; ?> </p>
<?php if($categoria == 'administrador' || $tarefa['utilizador_id'] == $utilizador_id) : ?>

   <button type="submit" class="edit-task"> <a href="editar2_tarefa.php ? id=<?php echo $tarefa['id']; ?>"> Editar </a> </button> <br> <br>
<button type="submit" class="delete-task"> <a href="delete1_tarefa.php ? id = <?php echo $tarefa['id']; ?>"> Excluir </a> </button>

<?php endif; ?>
</li>
<?php endwhile; ?>
</ul>

<div class="adicionar">
<a href="adicinar2_tarefa.php"> Adicionar Tarefa </a> <br> <br>
<a href="dashboard3.php"> Voltar a Pagina Inicial </a>

</div>

<footer>

    <p> &copy; 2024   Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
    <a href="somativa2.php"> Somativa 2 </a>
</footer>

<?php
$incluirScript = true;

   if($incluirScript) {
    echo "<script src='dashboard3.js'> </script";
   }
?>

</body>
</html>
