<?php

//sesssion_start();


include("bancoDadosConect.php");

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $produto_id = $_POST['produto_id'];
    $quantidade = $_POST['quantidade'];

    $sql = "UPDATE produtos SET quantidade = quantidade - $quantidade WHERE id = $produto_id";

    if($conexao->query($sql) === TRUE) {
        echo "Produto retirado com sucesso!";
    } else {
        echo "Erro: " . $sql . "<br>" . $conexao->error;
    }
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

<h1> Retirar Produtos </h1>

<form action="retirar_produtos.php" method="post">

<label for="produto_id">  ID do Produto </label>
<input type="number" id="produto_id" name="produto_id" required>

<label for="quantidade"> Quantidade: </label>
<input type="number" id="quantidade" name="quantidade" required>

<button type="submit"> Retirar </button>



</form>

<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>

<?php include("footer.php"); ?> 

</body>
</html>