<?php

session_start();
if(!isset($_SESSION['utilizador_id'])){
header('Location: index.php');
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
    echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
   }

?>
 
</head>
<body>
    
<header class="navbar">

<div class="container">

<a href="#" class="logo" > XhalungaInc </a>

<nav>

<ul>

    <li><a href="produtosDisponiveis.php"> Produtos Disponiveis </a></li>
    <li><a href="cadastro01_produtos.php"> Registar Produtos  </a></li>
    <li><a href="relatorios_detalhados.php"> Relatorios  </a></li>
    <li> <a href="retirar_produtos.php"> Retirar Produtos  </a></li>
    <li> <a href="verificar_estoque.php"> Verificar Estoque </a></li>
    <li> <a href="filtro_pesquisar.php"> Pesquisar</a></li>
    <li> <a href="sair.php"> Sair </a> </li>
</ul>

</nav>

</div>
</header>

<main class="container">
    <h1> Bem-vindo ao Sistma de Gestao de Estoque </h1>

    <section class="dashboard">
        <div class="card">

        <h2> Produtos Disponiveis  </h2>
        <p> Gerencie seus produtos em estoque. </p>
        <a href="produtosDisponiveis.php" class="btn"> P. Disponiveis  </a>

        </div>
        <div class="card">
            <h2> Registo de Produtos  </h2>
            <p> Registe os seus Produtos. </p>
            <a href="cadastro01_produtos.php" class="btn"> Registar </a>
        </div>

        <div class="card">
            <h2> Disponibilizar Produtos  </h2>
            <p> Disponibilize os produtos Registados em estoque. </p>
            <a href="disponibilizar_produtos.php" class="btn"> Disponibilizar</a>
        </div>

        <div class="card">
            <h2> Relatorios  </h2>
            <p> Relatorio do Sistema. </p>
            <a href="relatorios_detalhados.php" class="btn"> Ver Relatorios </a>
        </div>

        <div class="card">
<h2> Retirar Produtos </h2>
<p> Subtrai os produtos em estoque. </p>
<a href="retirar_produtos.php" class="btn"> Retirar </a>

        </div>

        <div class="card">
<h2> Verificar Estoque  </h2>
<p> Veja seus estoques armazenados. </p>
<a href="verificar_estoque.php" class="btn"> Ver estoque </a>

        </div>
    </section>

</main>


</div>

<?php include("footer.php"); ?> 

</body>
</html>