<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="config.css">

    <style>

@charset "utf_8";

body{
    font-family: Arial, Helvetica, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4 ;


}
.navbar {
    background-color: #333;
    color: #fff;
    padding: 10px;
    text-align: center;
}
.navbar a:hover {
    background-color: #ddd;
    color: #333;
}
.container {
    width: 80%;
    margin: auto;
    overflow: hidden;
}
table {
    width: 100%;
    margin: 20px 0;
    border-collapse: collapse;

}
table, th, td {
    border: 1px solid #ddd;
}
th, td {
    padding: 10px;
    text-align: left;
}
th {
    background-color: #333;
    color: #fff;
}

    </style>

</head>
<body>
    <header class="navbar">
        <nav>
            <a href="xhalungaInc.php"> Home </a>
            <a href="produtos.php"> Produtos </a>
            <a href="faturas.php"> Faturas </a>

        </nav>
    </header>
    
<div class="container">

<h1> Gestao de Produtos </h1>

<form action="xhalungaInc.php" method="post">

<input type="text" name="nome" placeholder="Nome do Produto" required> <br>
<input type="number" name="quantidade" placeholder="Quantidade" required> <br>
<input type="number" name="preco" step="0.01" placeholder="Preco" required>

<button type="submit"> Adicionar Produto </button>


</form>

<table>

<tr>
    <th> Nome </th>
    <th> Quantidade </th>
    <th> Preco </th>
</tr>

<?php while ($row = $produtos -> fetch_assoc()): ?>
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

// dashboard.php

session_start();
include("bancoDados.php");

if($_SESSION['categoria'] != "gerente") {
    echo "Acesso negado!";
    exit;
}

if($_SESSION["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $quantidade = $_POST["quantidade"];
    $preco = $_POST["preco"];

    $sql = "INSERT INTO produtos (nome, quantidade, preco) VALUES ('$nome', '$quantidade', '$preco')";
    $conexao -> query($sql);


}

$sql = "SELECT * FROM produtos";
$produtos = $conexao -> query($sql);

?>


<script src="config.js"></script>

<script>


document.addEventListener('DOMContentLoaded', function() {

// Funcao para exibir alertas

function showAlert(message) {
alert(message);
}

// Validacao de formulario de login

const loginForm = document.querySelector('form[action="entrar.php"]');

if(loginForm) {

loginForm.addEventListener('submit', function(event){

    const nomeUtilizador = loginForm.querySelector('input[name="nomeUtilizador"]').value;

    const senha = loginForm.querySelector('input[name="senha"]').value;

    if(nomeUtilizador === '' || senha === ''){
        showAlert('Porfavor,preencha todos os campos .');
        event.preventDefault();
    }
})

}

// Validacao de formulario 

const produtosForm = document.querySelector('form[action="xhalungaInc.php"]');
if(produtosForm){
    produtosForm.addEventListener('submit', function(event) {

        const nome = produtosForm.querySelector('input[name="nome"]').value;
        const quantidade = produtosForm.querySelector('input[name="quantidade"]').value;
        const preco = produtosForm.querySelector('input[name="preco"]').value;

        if(nome === '' || preco === '') {
            showAlert('Por favor, preencha todos os campos.');

            event.preventDefault();
        }
    });
}

// Validacao de formulario de faturas 

const faturaForm = document.querySelector('form[action="faturas.php"]');
    if(faturaForm) {

        faturaForm.addEventListener('submit', function(event) {
            const produtosId = faturaForm.querySelector('input[name="produto_id"]').value;
            const quantidade = faturaForm.querySelector('input[name="quantidade"]').value;
            const nomeTrabalhador = faturaForm.querySelector('input[name="nomeTrabalhador"]').value;

              if(produtosId === '' || quantidade === '' || nomeTrabalhador === '') {

                showAlert('Por favor, preencha todos os campos. ');
                event.preventDefault();

              }
        })
    }


} )

</script>

</body>
</html>