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
  
<?php

// Sistema de login e registro   (login.php)

session_start();

if(!isset($_SESSION['utilizador_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';

if($_SESSION['tipo'] == 'gerente') {

    // Codigo do gerente 

    echo "a href='cadastrar_produto.php'> Cadastrar Produto </a>";

} else {

    // Codigo para funcionario 

    echo "Bem Vindo, funcionario!";
}

// Exibir Produtos 

//$stmt = $pdo -> query("SELECT * FROM produtos");
$stmt = $mysqli -> query("SELECT * FROM produtos");
$produtos = $stmt -> fetchAll();


?>

<h1> Produtos </h1>

<table>

  <tr>
      <th> Nome </th>
      <th> Descricao </th>
      <th> Preco </th>
      <th> Quantidade </th>
      <th> Alerta </th>
  </tr>

  <?php  foreach ($produtos as $produto): ?> 
    <tr>
        <td> <?php $produto['nome'] ?> </td>
        <td> <?php $produto['descricao'] ?> </td>
        <td> <?php $produto['quantidade'] ?> </td>
    </tr>
    <?php endforeach; ?>

</table>


</body>
</html>