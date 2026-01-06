<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='style.css'>";
}

?>


</head>
<body>

<div class="principal">

<h2> Tarefas </h2>

<form action="tarefass.php" method="post">

<label for="titulo"> Titulo: </label>
<input type="text" id="titilo" name="titulo" required>

<label for="descricao"> Descricao: </label>
<textarea name="descricao" id="descricao" required>  </textarea>

<button type="submit"> Adicionar Tarefas </button>

</form>

<h3> Minhas Tarefas </h3>

  <ul>
    <?php foreach ($tarefas as $tarefa) : ?>
      <li  id="tarefa">  <?php echo htmlspecialchars($tarefa['titulo']); ?> 
         <span class="tarefa-titulo> <?php echo htmlspecialchars($tarefa['titulo']); ?> </span>
         <span class="tarefa-descricao">
        <?php echo htmlspecialchars($tarefa['descricao']); ?>   </spann>
      
        <?php if ($categoria == "administrador" || $tarefa['utilizador_id'] == $utilizador_id) : ?> 

          <button class="editar-botao" onclick="editarTarefa"> Editar </button>
          <button class="delete-botao" onclick="deleteTarefa"> Excluir </button>

          <?php endif; ?>


      </li>

        <?php endforeach; ?>
  </ul>

</div>

<?php include("footer.php"); ?>


<?php

$incluirScript = true;

   if($incluirScript) {
    echo "<script src='tarefas.js'> </script";
   }

?>

</body>
</html>