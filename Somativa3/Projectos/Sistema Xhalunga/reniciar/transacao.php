<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  
<header class="navbar">
        <nav>
            <a href="xhalungaInc.php"> Home </a>
            <a href="produtos.php"> Produtos </a>
            <a href="faturas.php"> Faturas </a>
            <a href="reportes.php"> Relatorios de Venda </a>
            <a href="transacao.php"> TRansacoes  </a>


        </nav>
    </header>

<div class="container">

<h1> Historico de Transacoes </h1>

<table>

<tr>
    <th> ID </th>
    <th> Produto </th>
    <th> Quantidade </th>
    <th> Total </th>
    <th> Funcionario </th>
    <th> Data </th>

</tr>

<?php while ($row = $faturas -> fetch_assoc()): ?>
    <tr>

    <td> <? = $row['id'] ?> </td>
    <td> <? $row['produto_id'] ?> </td>
    <td> <? $row['quantidade'] ?> </td>
    <td> <? $row['total'] ?> </td>
    <td> <? $row['Trabalhador_nome'] ?> </td>
    <td> <? $row['criado_em'] ?></td>

    </tr>
    <?php endwhile; ?>


</table>

<?php

session_start();
include('bancoDados.php');

if(!isset($_SESSION['utilizador_id'])) {
    header("Location: entrar.php");
    exit;
}

$sql = "SELECT * FROM faturas";
$faturas = $conexao -> query($sql);

?>

</div>


</body>
</html>