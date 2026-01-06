<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pesquisa de Produtos</title>

<?php

$incluirEstilos = true;

   if($incluirEstilos) {
    echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
   }

?>

</head>
<body>
<header>
<div class="container">
<div id="branding">

<h1>Gestão de Estoque</h1>

</div>
<nav>
<ul>
<li><a href="adminDashboard.php">Dashboard</a></li>
<li class="current"><a href="filtro_pesquisar.php">Pesquisar Produtos</a></li>

</ul>
</nav>
</div>
</header>

<section id="search-products">

<div class="container">
<h1>Pesquisa de Produtos</h1>

<form action="pesquisar_produtos.php" method="GET">

<label for="search">Pesquisar:</label>
<input type="text" id="search" name="search" required>
<button type="submit">Pesquisar</button>
</form>
</div>
</section>

<?php include("footer.php"); ?>

</body>
</html>
