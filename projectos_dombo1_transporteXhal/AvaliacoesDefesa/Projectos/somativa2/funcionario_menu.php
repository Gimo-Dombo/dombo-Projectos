<?php

include("bancoDados.php");
session_start();

if(!isset($_SESSION['utilizador_id']) || $_SESSION['categoria'] != 'funcionario') {
    header("Location: index.php");
    exit();
}

$utilizador_id = $_SESSION['utilizador_id'];

$sql = "SELECT * FROM lista_tarefa WHERE utilizador_id = '$utilizador_id'";
$result = $conexao -> query($sql);

$tarefas = [];
while($row = $result->fetch_assoc()) {
    $tarefas = $row;
}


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
 echo "<link rel='stylesheet' type='text/css' href='style.css'>";
}

?>
</head>
<body>
   

<?php include('header.php'); ?>

<div class="principal">

<h2> Todas as Tarefas </h2>

<ul id="lista-tarefa">

<?php foreach ($tarefas as $tarefa) : ?>

    <li id="tarefa-"> <?php echo $tarefa['id']; ?> 

    <span class="tarefa-titulo"> 
        <?php htmlspecialchars($tarefa['titulo']); ?> 
    </span>
    <span class="tarefa-descricao">
        <?php htmlspecialchars($tarefa['descricao']);  ?> 
    </span>

    <button class="editar-botao"  onclick="editarTarefa
        <?php echo $tarefa['id']; ?> )"> Editar 
    </button>
    <button id="delete-botao(<?php echo $tarefa['id']; ?>"> Excluir
        
    </button>

</li>
<?php endforeach; ?>
</ul>
</div>

<?php include('footer.php'); ?>

<?php

$incluirScript = true;

   if($incluirScript) {
    echo "<script src='tarefas.js'> </script";
   }

?>


</body>
</html>