<?php

include("bancoDados.php");
// session_start();

if(isset($_SESSION['utilizador_id'])) {
    if($_SESSION['categoria'] == 'administrador') {
        header("Location: menu_admin.php");
    } elseif ($_SESSION['categoria'] == 'funcionario') {
        header("Location: funcionario_menu.php");
    }
    exit();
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

<?php include("header.php"); ?>
<div class="principal">

<h1> Bem vindo ao sitema de gerenciamento de tarefas </h1>

<p> Por favor, faca login ou registe - se para continuar . </p>
<a href="entrar.php" class="button"> Login </a>

<a href="registo.php" class='button'> Registar </a>
</div>


<?php include("footer.php"); ?>


<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>

</body>
</html>