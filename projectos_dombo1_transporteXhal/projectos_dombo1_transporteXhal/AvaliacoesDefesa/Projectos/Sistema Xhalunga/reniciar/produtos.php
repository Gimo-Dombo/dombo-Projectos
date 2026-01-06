<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="config.css">

    <style>

@charset "utf_8";

@charset'utf-8';
body{
    font-family: Arial, Helvetica, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}
.navbar{
    background-color: #333;
    color: #fff;
    padding: 10px 0;
}
.navbar {
    background-color: #333;
    color: #fff;
    padding: 10px 0;
}
.navbar .container{
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.navbar .logo {
    font-size: 24px;
    font-weight: bold;
    color: #fff;
    text-decoration: none;
}
.navbar nav ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
}
.navbar nav ul li {
margin-left: 20px;
}
.navbar nav ul li a {
color: #fff;
text-decoration: none;
padding: 10px 15px;
display: block;
}
.navbar nav ul li a:hover {
    background-color: #575757;
    border-radius: 5px;
}
.container{
    width: 80%;
    margin: auto;
    overflow: hidden;
}
h1 {
    text-align: center;
    margin-top: 20px;
}
.dashboard {
display: flex;
flex-wrap: wrap;
justify-content: space-around;
margin-top: 20px;
}
.card {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    width: 30%;
    margin: 10px;
    padding: 20px;
    text-align: center;
}
.card h2 {
    margin-top: 0;
}
.card p {
    color: #666;
}
.card .btn {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 20px;
    background-color: #333;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
}
.card .btn:hover {
    background-color: #575757;

}
.footer {
    background-color: #333;
    color: #fff;
    text-align: center;
    padding: 10px 0;
    position: fixed;
    bottom: 0;
    width: 100%;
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

    <h1> Produtos diponiveis </h1>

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

$sql = "SELECT * FROM produtos";
$produtos = $conexao-> query($sql);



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