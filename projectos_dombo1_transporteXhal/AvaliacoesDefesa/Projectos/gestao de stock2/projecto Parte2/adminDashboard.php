 <?php
/*
session_start();
if($_SESSION['categoria'] != 'administrador') {
    header("Location: login.php");
    exit();
} */
    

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
<header class="container">


<h1> Bem vindo, Administrador </h1>
<div id="branding">

<nav>
    <ul>
        <li class="current"> <a href="cadastro_produtos.php"> Cadastrar Produtos </a></li>
        <li> <a href="registo.php"> Cadastrar Utilizadores </a></li>
        <li> <a href="verificar_estoque.php"> Verificar Estoque </a></li>
        <li> <a href="relatorios_detalhados.php"> Emitir Relatorios </a></li>
        <li> <a href="auditoria.php"> Auditoria do Sistema </a></li>
    </ul>
</nav>

</div>

</header>

<section id="showcase">

<h2> Gerenciamento de Utilizadores </h2>

<p> Aqui pode gerenciar os Utilizadores do Sistema. </p>

<form action="gerenciar_utilizador.php" method="post">

<label for="utilizador_id"> ID do Utilizador: </label>
<input type="number" id="utilizador_id" name="utilizador_id" required>

<label for="acao"> Acao: </label> 
<select name="acao" id="acao" required>
   <option value="ativar"> Ativar </option>
   <option value="desativar"> Desativar </option>
   <option value="remover"> Remover </option>
</select>

<button type="submit"> Executar </button>

</form>

</section>

<section id="showcase">

<div class="container">
<h2> Relatorios detalhados </h2>
<p> Aqui pode visualizar relatorios detalhados do Sistema </p>

<form action="relatorios_detalhados.php" method="post">

<label for="tipo_relatorio"> Tipo de Relatorio </label>
<select name="tipo_relatorio" id="tipo_relatorio" required>
    
      <option value="diario"> Diario </option>
      <option value="semanal"> Semanal </option>
      <option value="mensal"> Mensal </option>

</select>

<button type="submit"> Gerar Relatorios </button>

</form>
</div>
</section>

<footer>
    <p> Gestao de Estoque &copy; 2024 </p>
</footer>


</body>
</html>