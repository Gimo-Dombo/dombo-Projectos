<?php

include("bancoDadosConect.php");

session_start();
if(!isset($_SESSION['utilizador_id'])) {
    header("Location: index.php");
    exit();

} 

// Obter todos osprodutos

$sql = "SELECT * FROM produtos";
$result = $conexao->query($sql);

// Obter produtos mais procurados

$sql_procurados = "SELECT * FROM produtos_procurados ORDER BY quantidade_total DESC LIMIT 10";
$result = $conexao->query($sql_procurados);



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
    
<h1>
    Selecao de Produtos 
</h1>
<form action="processo_selecao.php" method="post">
    <h2> Produtos mais Procurados </h2>

    <table>
        <tr>
            <th> Selecionar </th>
            <th> Nome </th>
            <th> Quantidade </th>
            <th> Preco </th>
        </tr>

        <?php while($row = $sql_procurados->fetch_assoc()): ?>
            <?php
             $produto_id = $row['produto_id']; 
             $sql_produto = "SELECT * FROM produtos WHERE id='$produto_id'";
             $produto_result = $conexao->query($sql_produto);
             $produto_result->fetch_assoc();

             ?>
             <tr>
                <td> <input type="checkbox" name="selecionar_produtos[]" value="<?php echo $produto['id']; ?>"></td>
                <td> <?php echo $produto['nome']; ?> </td>
                <td> <?php echo $produto['quantidade']; ?> </td>
                <td> <?php echo $produto['preco']; ?>  </td>
             </tr>

             <?php endwhile; ?>

    </table>

    <h2> Todos os Produtos </h2>
    <table>
        <tr>
            <th> Selecionar </th>
            <th> Nome </th>
            <th> Quantidade </th>
            <th> Preco </th>
        </tr>

        <?php while($row = $sql_procurados->fetch_assoc()): ?>

            <tr>
            <td> <input type="checkbox" name="selecionar_produtos[]" value="<?php echo $produto['id']; ?>"></td>
                <td> <?php echo $produto['nome']; ?> </td>
                <td> <?php echo $produto['quantidade']; ?> </td>
                <td> <?php echo $produto['preco']; ?>  </td>
            </tr>
            <?php endwhile; ?>

    </table>

    <input type="submit" value="Processar Selecao">

</form>


</body>
</html>