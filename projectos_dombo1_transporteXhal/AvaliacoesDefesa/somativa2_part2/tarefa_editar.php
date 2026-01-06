 <?php


?>
 
 <!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Editar Tarefa</title>

<?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
}
?>

</head>
<body>
<header>

<h1>Editar Tarefa</h1>

</header>

<div class="container">



<form method="POST" action="editar2_tarefa.php?id=<?php echo $tarefa_id; ?>">

<input type="text" name="titulo" value="<?php echo $tarefa['titulo']; ?>" required>

<textarea name="descricao" required><?php echo $tarefa['descricao']; ?></textarea>

<button type="submit">Salvar</button>
</form>

<form action="editar2_tarefa.php" method="get">

<input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>">
<button type="submit"> Excluir </button>

</form>

<?php if (isset($error)): ?>

<p style="color: red;"><?php echo $error; ?></p>

<?php endif; ?>

<a href="dashboard.php">Voltar ao Dashboard</a>

</div>
<footer>
<p> &copy; 2024 Somativa 2 Gestao de Tarefa </p>
</footer>
</body>
</html>
