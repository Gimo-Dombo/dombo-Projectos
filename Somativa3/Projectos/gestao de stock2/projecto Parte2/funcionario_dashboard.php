<?php

/*

session_start();
if($_SESSION['categoria'] != 'funcionario') {
    header("Location: login.php");
    exit();
}
    */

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
    echo "<link rel='stylesheet' type='text/css' href='menu2.css'>";
   }

?>
</head>
<body>

<h1> Bem vindo, Funcionario! </h1>

<nav>
    <ul>
        <li> <a href="cadastro_produtos.php"> Cadastrar Produtos </a></li>
        <li> <a href="retirar_produtos.php"> Retirar Produtos </a></li>
    </ul>
</nav>

<section>

<form action="cadastro_produtos.php" method="post">

<label for="nome"> Nome: </label>
<input type="text" id="nome" name="nome" required>

<label for="preco"> Preco: </label>
<input type="number" id="preco" name="preco" required>

<label for="quantidade"> Quantidade: </label>
<input type="number" name="quantidade" id="quantidade" required>

<label for="validade"> Validade: </label>
<input type="date" name="validade" id="validade" required>

<button type="submit"> Cadastrar </button>

</form>


</section>

<section>

<h2> Retirar Produtos </h2>
<p> Aqui voce pode retirar produtos do estoque. </p>

<form action="retirar_produtos.php" method="post">

<label for="produto_id"> ID do Produto </label>
<input type="number" name="produto_id" id="produto_id" required>

<label for="quantidade"> Quantidade: </label>
<input type="number" id="quantidade" name="quantidade" required>

<button type="submit"> Retirar </button>

</form>

</section>




</body>
</html>