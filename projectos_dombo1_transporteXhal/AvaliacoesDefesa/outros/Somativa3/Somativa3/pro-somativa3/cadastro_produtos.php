<?php

session_start();


include("bancoDadosConect.php");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $validade = $_POST['validade'];

    $sql = "INSERT INTO produtos (nome, preco, quantidade, validade) VALUES ('$nome', '$preco', '$quantidade', '$validade')";

    if($conexao->query($sql) === TRUE) {
        echo "Produto cadastrado com sucesso";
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
    echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
   }

?>
</head>
<body>

<div>

<h1> Cadastrar Produtos </h1>

<form action="cadastro_produtos.php" method="post"> 

<label for="nome"> Nome do Produto: </label>
<input type="text" id="nome" name="nome" required>
<label for="preco"> Preco: </label>
<input type="number" id="preco" name="preco" required>
<label for="quantidade"> Quantidade: </label>
<input type="number" id="quantidade" name="quantidade" required>
<label for="validade"> Validade: </label>
<input type="date" id="validade" name="validade">

<button type="submit"> Cadastrar </button>

</form>

</div>

<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>
    
</body>
</html>