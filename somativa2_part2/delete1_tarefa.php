<?php

session_start();

if(!isset($_SESSION['utilizador_id'])) {
    header("Location: login.php");
    exit();
}

include("bd.php");

$utilizador_id = $_SESSION['utilizador_id'];
$categoria = $_SESSION['categoria'];

if($categoria == 'administrador') {
    $sql = "SELECT lista_tarefa.id, lista_tarefa.titulo, lista_tarefa.descricao, lista_tarefa.completado, utilizadores.nome_utilizador FROM lista_tarefa JOIN utilizadores ON lista_tarefa.utilizador_id = utilizadores.id";

} else {
    $sql = "SELECT * FROM lista_tarefa WHERE utilizador_id = '$utilizador_id'";
}

$result = $conexao->query($sql);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
}

?>

</head>
<body>
   
<header>
    <h1> Bem vindo, <?php echo $categoria; ?> </h1>
    <nav>
        <ul>
 <?php if($categoria == 'administrador'): ?>
       <li> <a href="admin_dashboard.php">Gerenciar  utilizadores </a> </li>
         <?php endif; ?>

   <li> <a href="logout.php"> Logout </a> </li>
 </ul>
 </nav>
</header>
    <div class="container">

      

     

         <h2> Tarefas </h2>
<ul id="lista-tarefa">

         <?php while($tarefa = $result -> fetch_assoc()): ?>

<li data-id="<?php echo $tarefa['id']; ?>">
<h3><?php echo $tarefa['titulo']; ?></h3>
<p><?php echo $tarefa['descricao']; ?></p>
<p><?php echo $tarefa['completado'] ? 'Concluída' : 'Pendente'; ?></p>

<?php if ($categoria == 'administrador'): ?>
<p>Utilizador: <?php echo $tarefa['nome_utilizador']; ?></p>
<?php endif; ?>

<p> <?php if ($categoria == 'administrador' || $tarefa['utilizador_id'] == $utilizador_id): ?> </p>

    <form action="delete11_tarefa.php" method="post">

    <input type="hidden" name="tarefa_id" value="<?php echo $tarefa['id'];?>">
    <button type="submit" class="delete-task"> Excluir </button>

    </form>
    <?php endif; ?>
</li>
<?php endwhile; ?>
</ul>
<div class="adicionar">
<a href="adicinar2_tarefa.php"> Adicionar Tarefa </a>
    </div>

</div>


    <footer>
    <p> &copy; 2024   Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
    <a href="somativa2.php"> Somativa 2 </a>
</footer>



</body>
</html>