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

<header>
    <nav>
        <ul>
            <li> <a href="somativaMenu.php"> Pagina Inicial </a></li>
            <li> <a href="registo.php"> Registar </a></li>
            <li> <a href="lista_tarefas.php"> Tarefas </a></li>
            <li> <a href="sair.php"> Sair </a></li>
        </ul>
    </nav>
</header>





<footer> 
    <p> &copy; 2024 Somativa 2  Gerenciar Tarefa</p>
</footer>
</body>
</html>