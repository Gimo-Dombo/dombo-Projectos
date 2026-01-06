<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>

table{
    width: 100%;
    border-collapse: collapse;
}
table, th, td {
    border: 1px solid black;
}
th, td {
    padding: 10px;
    text-align: left;
}

    </style>
</head>
<body>
    <div>

    <h2> Cadastro de Produtos </h2>
    <form action="" method="post">
        <label for=""> Nome do Produto: </label>
        <input type="text" id="nome" name="nomeProduto" required><br>
        <label for="preco"> Preco</label>
        <input type="number" id="preco" name="preco" step="0.01" required><br>
        <br>
        <label for="quantidade"> Quantidade: </label>
        <input type="number" id="quantidade" name="quantidade" required> <br>
        <br>
        <input type="submit" value="Cadastrar Produto">

    </form>

    </div>

    <div>
<?php
$servidor = "localhost";
$utilizador = "root";
$senha = "";
$db = "listaFerragem";

//  Cria conexao
$conexao = new mysqli($servidor, $utilizador, $senha, $db);


// Verificar conexao 
if($conexao -> connect_error) {
    die("Conexao falhou: " . $conexao -> connect_error);

}

// Receber dados do formulario

$nome = $_POST['nomeProduto'];
$preco = $_POST['preco'];
$quantidade = $_POST['quantidade'];

//Inserir dados na tabela 

$sql = "INSERT INTO produtos (nomeProduto, preco, quantidade) VALUES ('$nome', '$preco', '$quantidade')";

if($conexao -> query($sql) === TRUE) {
    echo "Novo Produto cadastrado com sucesso!";
} else {
    echo "Erro: " . $sql . "<br>" . $conexao -> error;

}

// Fechaconexao

$conexao -> close();

?>

    </div>




</body>
</html>