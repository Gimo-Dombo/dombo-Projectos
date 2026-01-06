<?php

session_start();
if (!isset($_SESSION['utilizador_id']) || $_SESSION['categoria'] !== 'funcionario') {
    header('Location: login.php');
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

<header>

<h1> Bem vindo, Funcionário </h1> <br>

<nav>
    <ul>
    <li> <a href="inicial.php"> Pagina Inicial </a></li>
        <li> <a href="cadastro01_produtos.php"> Cadastrar Produtos </a></li>
        <li> <a href="retirar_produtos.php"> Retirar Produtos </a></li>
        <li> <a href="sair.php"> Sair </a> </li>
    </ul>
</nav>

</header>

<section>

<h2> Registar Produtos </h2>
<p> Faca o registo dos produtos </p>

<form action="cadastro_produtos.php" method="post">

<label for="nome"> Nome: </label>
<input type="text" id="nome" name="nome" required>

<label for="preco"> Preco: </label>
<input type="number" id="preco" name="preco" required>

<label for="quantidade"> Quantidade: </label>
<input type="number" name="quantidade" id="quantidade" required>

<label for="validade"> Validade: </label>
<input type="date" name="validade" id="validade" required>

<label for="tipo_material"> Material: </label>
<select id="tipo_material" name="tipo_material" required>
<option value="eletrico">Eletricos</option>
<option value="canalizacao"> Canalizacao </option>
<option value="construcao"> Construcao </option>
<option value="diversos"> Outros </option>
</select>

<label for="disponivel"> Disponibilidade: </label>
<select name="disponivel" id="disponivel">
    <option value="1"> Activar </option>
    <option value="0"> Inactivo </option>
</select>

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

<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>

<?php include("footer.php"); ?>
</body>
</html>