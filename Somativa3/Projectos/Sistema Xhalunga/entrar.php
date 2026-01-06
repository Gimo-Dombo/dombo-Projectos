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
    
<form action="" method="post">


<label for="nomeUtilizador"> Nome do Utilizador: </label>
<input type="text" name="nome" placeholder="Digite seu Nome" required> <br><br>

<label for="senha"> Senha: </label>
<input type="password" name="senha" id="senha" placeholder="Digite sua Senha" required> <br> <br>

<button type="submit" id="botao"> Entrar </button>


</form>

</div>

<?php

// login.php

include("bancoDados.php");

if($_SERVER["REQUEST_METHOD"] == "POST") {

$nomeUtilizador = $_POST["nome"];
$senha = $_POST["senha"];

$sql = "SELECT * FROM utilizadores WHERE nomeUtilizador = '$nomeUtilizador'";
$result = $conexao -> query($sql);
$utilizador = $result -> fetch_assoc();

if($utilizador && password_verify($senha["senha"])) {
    $_SESSION["utilizador_id"] = $utilizador["id"];
    $_SESSION["categoria"] = $utilizador["categoria"];
    header("Location:  xhalungaInc.php");

} else{
    echo "Login falhou!";
}

}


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