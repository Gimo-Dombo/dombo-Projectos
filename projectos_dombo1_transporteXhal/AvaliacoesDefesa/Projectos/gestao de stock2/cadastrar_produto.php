
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<form method="post">

<p> Nome: <input type="text" name="nome" required> </p>
<p> Descricao: <input type="text" name="descricao" ></p>
<p> Preco: <input type="number" step="0.01" name="preco" required></p> <br>
<p> Quantidade: <input type="number" name="quantidade" required></p>
<p> Alerta de Quantidade: <input type="number" name="alerta_quantidade" required></p> <br>

<button type="submit" > Cadastrar </button>


</form>


<?php

// Cadastrar Produtos

session_start();

if(!isset($_SESSION['utilizador_id']) || $_SESSION['tipo'] != 'gerente') {

    header("Location: login.php");
    exit;
}

include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $alerta_quantidade = $_POST['alerta_quantidade'];

  //  $stmt = $pdo -> prepare("INSERT INTO produtos (nome, descricao, preco, quantidade) VALUES (?, ?, ?, ?, ?)");
  $stmt = $mysqli -> prepare("INSERT INTO produtos (nome, descricao, preco, quantidade) VALUES (?, ?, ?, ?, ?)");
    $stmt -> execute([$nome, $descricao, $preco, $quantidade, $alerta_quantidade]);

    echo "Produto cadastrado com sucesso!";

}



?>


</body>
</html>