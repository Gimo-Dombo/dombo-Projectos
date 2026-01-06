<?php
session_start();
if (!isset($_SESSION['utilizador_id'])) {
    header('Location: login.php');
    exit();
}

include("bd.php");



$utilizador_id = $_SESSION['utilizador_id'];
$categoria = $_SESSION['categoria'];

if ($categoria == 'administrador') {
    $sql = "SELECT * FROM lista_tarefa";
} else {
    $sql = "SELECT * FROM lista_tarefa WHERE utilizador_id = '$utilizador_id'";
}
$result = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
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

<h1>Bem-vindo, <?php echo $categoria; ?> </h1>

<nav>
<ul> 

<li> <a href="logout.php"> Logout </a> </li>

</ul>
</nav>
</header>

<?php if ($categoria == 'administrador'): ?>

<a href="admin_dashboard.php"> Gerenciar Utilizadores </a>

<?php endif; ?>

<h2>Tarefas</h2>
<ul>

       <?php while ($tarefa = $result->fetch_assoc()): ?>
<li>

  <h3> <?php echo $tarefa['titulo']; ?></h3>
<p> <?php echo $tarefa['descricao']; ?></p>
<p> <?php echo $tarefa['completado'] ? 'Concluída' : 'Pendente'; ?></p>

<?php  if ($categoria == 'administrador' || $tarefa['utilizador_id'] == $utlizador_id): ?>

<a href="editar_tarefa.php? id= <?php echo $tarefa['id']; ?>"> Editar </a>
<a href="delete_tarefa.php? id= <?php echo $tarefa['id']; ?>"> Excluir </a>

<?php endif; ?>
</li>

<?php endwhile; ?>
</ul>
<div class="adicinar">
<a href="adicioar_tarefa.php"> Adicionar Tarefa </a>
</div>
</body>
</html>
