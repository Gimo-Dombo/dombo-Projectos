<?php

include("bancoDadosConect.php");



if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produto_id = $_POST['produto_id'];

    $sql = "UPDATE produtos SET disponivel = 1 WHERE id = $produto_id";

    if($conexao->query($sql) === TRUE) {
        echo "Produto disponibilizado com sucesso!";
    } else {
        echo "Erro: " .$sql . "<br>" . $conexao->error;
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
    
<h1> Disponibilizar Produtos </h1>

<form action="disponibilizar_produtos.php" method="post">

<label for="produto_id"> ID do Produto </label>
<input type="number" id="produto_id" name="produto_id" required>

<button type="submit"> Disponibilizar </button>



</form>

<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>

<?php include("footer.php"); ?>


</body>
</html>