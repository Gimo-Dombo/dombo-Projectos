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

    $sql = "SELECT lista_tarefa.id, lista_tarefa.titulo, lista_tarefa.descricao, lista_tarefa.completado, utilizadores.nome_utilizador FROM lista_tarefa JOIN utilizadores ON lista_tarefa.utilizador_id = utilizadores.id";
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

<script src="scripts.js" defer></script>

</head>
<body>
    <header>
<nav> 

<h1>Bem-vindo, <?php echo $categoria; ?></h1>

<ul> 



<?php if ($categoria == 'administrador'): ?>

<li> <a href="admin_dashboard.php"> Gerenciar Utilizadores </a> </li>
<li> <a href="registo.php"> Registar </a></li>

<?php endif; ?>
<li> <a href="logout.php">Logout</a> </li>

</nav>

</header>

<h2>Tarefas</h2>

<ul id="lista-tarefa">

<?php while($tarefa = $result -> fetch_assoc()): ?>

<li data-id="<?php echo $tarefa['id']; ?>">
<h3><?php echo $tarefa['titulo']; ?></h3>
<p><?php echo $tarefa['descricao']; ?></p>
<p><?php echo $tarefa['completado'] ? 'Concluída' : 'Pendente'; ?></p>

<?php if ($categoria == 'administrador'): ?>
<p>Utilizador: <?php echo $tarefa['nome_utilizador']; ?></p>
<?php endif; ?>

<?php if ($categoria == 'administrador' || $tarefa['utilizador_id'] == $utilizador_id): ?>

  <!-- <form action="tarefa_editar" method="get">
        <input type="hidden" name="id" id="id" value="<?php $tarefa['id']; ?>">
        <button type="submit"> Editar </button>
    </form> 
-->

    <button class="editar2_tarefa">Editar</button>
<button class="delete1_tarefa">Excluir</button>
<?php endif; ?>

</li>
<?php endwhile; ?>
</ul>

<a href="adicinar2_tarefa.php"> Adicionar Tarefa </a>





</body>
</html>
