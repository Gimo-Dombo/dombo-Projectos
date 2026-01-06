<?php

include("bancoDadosConect.php");

session_start();


if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $utilizador_id = $_SESSION["utilizador_id"];

    $produto_id = $_POST['produto_id'];
    $quantidade = $_POST['quantidade'];

    // Verificar a quantidade disponivel

    $sql = "SELECT quantidade, preco FROM produtos WHERE id='$produto_id'";
    $result = $conexao->query($sql);
    $produto = $result->fetch_assoc();

    if($produto['quantidade'] < $quantidade) {
        echo "Alerta:    Nao ha estoque disponivel!";
    } else {
        $total = $produto['preco'] * $quantidade;
    

    // Atualizar a quantidade de produtos 

    $nova_quantidade = $produto['quantidade'] - $quantidade;
    $sql = "UPDATE produtos SET quantidade = quantidade - $quantidade WHERE id = $produto_id";
    $conexao->query($sql);


    // Registar Retirada

    $sql = "INSERT INTO retirada_produtos(produto_id, utilizador_id, quantidade, total) VALUES ('$produto_id', '$utilizador_id', '$quantidade', '$total')";
    $conexao->query($sql);

    echo 'Retirada feita com sucesso';

// Registar a acao na auditoria

$sql = "INSERT INTO logs (utilizador_id, acao) VALUES ('$utilizador_id', 'Retirada de $quantidade unidades do produto $produto_id')";
$conexao->query($sql);

}
}

$sql = "SELECT * FROM produtos";
$result = $conexao->query($sql);



/*
    $sql = "UPDATE produtos SET quantidade = quantidade - $quantidade WHERE id = $produto_id";

    if($conexao->query($sql) === TRUE) {
        echo "Produto retirado com sucesso!";
    } else {
        echo "Erro: " . $sql . "<br>" . $conexao->error;
    }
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
    echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
   }

?>

</head>
<body>

<h1> Retirar Produtos </h1>

<form action="retirar_produtos.php" method="post">

<!--
<label for="produto_id">  ID do Produto </label>
<input type="number" id="produto_id" name="produto_id" required>
-->

<select name="produto_id" id="produto_id">
    <?php while($row = $result->fetch_assoc()): ?>
        <option value="<?php echo $row['id']; ?>"> <?php echo $row['nome']; ?> </option>
        <?php endwhile; ?>
</select>

<label for="quantidade"> Quantidade: </label>
<input type="number" id="quantidade" name="quantidade" required>

<button type="submit"> Retirar </button>



</form>

<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>

<?php include("footer.php"); ?> 

</body>
</html>