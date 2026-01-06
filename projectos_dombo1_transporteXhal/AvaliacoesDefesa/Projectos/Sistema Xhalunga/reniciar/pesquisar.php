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

    <form action="" method="get"> 

    <input type="text" name="pesquisar" placeholder="Pesquisar Produtos " value=" <?= $pesquisar ?> ">
    <button type="submit" > Pesquisar </button>

    </form>

    <table>

<tr>
    <th> Nome </th>
    <th> Quantidade </th>
    <th> Preco </th>
</tr>

<?php

while($row = $produtos -> fetch_assoc()):
?>
<tr>
<td> <? $row["nome"] ?> </td>
<td> <? $row["quantidade"] ?> </td>
<td> <? $row["preco"] ?> </td>

</tr>

<?php
endwhile;
?>

</table>


    </div>


    <?php

session_start();
include("bancoDados.php");

$pesquisar = $_GET['equisar'] ?? '';
$sql = "SELECT * FROM prodtos WHERE nome LIKe '%$pesquiar%'";
$produtos = $conexao -> query($sql);

?>
    


</body>
</html>