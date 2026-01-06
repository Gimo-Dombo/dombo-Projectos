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

   <button type="submit" class="tarefa_editar"> <a href="editar2_tarefa.php ? id=<?php echo $tarefa['id']; ?>"> Editar </a> </button> <br> <br>

<button type="submit" class="delete-tarefa"> <a href="delete1_tarefa.php ? id = <?php echo $tarefa['id']; ?>"> Excluir </a> </button>

<?php endif; ?>

</li>
<?php endwhile; ?>

</ul>
<a href="adicinar2_tarefa.php"> Adicionar Tarefa </a>



<div class="container">

<table>
   <tr>
      <th> Titulo </th>
      <th> Descricao </th>

      <?php if($categoria == 'administrador'): ?>
         <th> Utilizadores </th>

         <?php endif; ?> 
         <th> Acoes </th>
   </tr>

   <?php while($tarefa = $result->fetch_assoc()): ?>
      <tr>
         <td> <?php echo $tarefa['titulo']; ?> </td>
         <td> <?php echo $tarefa['descricao']; ?> </td>
         <?php if($categoria == 'administrador'): ?> 
            <td> <?php echo $tarefa['nome_utilizador']; ?> </td>

            <?php endif; ?> 
            <td>
               <a href="editar2_tarefa.php?id=<?php echo $tarefa['id']; ?>"> Editar </a>
               <a href="delete1_tarefa.php?id='<?php echo $tarefa['id']; ?>"> Excluir </a>
            </td>
      </tr>

      <?php endwhile; ?>

</table>


</div>
<?php
$incluirScript = true;

   if($incluirScript) {
    echo "<script src='dashboard3.js'> </script";
   }

?>

<footer>
    <p> &copy; 2024 Somativa 2  Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
</footer>

</body>
</html>