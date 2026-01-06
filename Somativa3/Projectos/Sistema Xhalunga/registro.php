<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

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
    

<h1>Registro</h1>
<div class="container">

<form action="" method="post">

<label for="nome"> Nome: </label>
<input type="text" name="nome" placeholder="Digiteseu nome" required><br> <br>
<label for="senha"> Senha: </label>
<input type="password" name="senha" placeholder="Insire sua senha" required> <br> <br>

<select name="categoria" id="categoria"> 

<option value="funcionario"> Funcionario </option>
<option value="gerente"> Gerente </option>

</select>

<button type="submit"> Registrar </button>


</form>

</div>

<script>

document.addEventListener('DOMCntentLoaded', function() {

    // Funcao para exibir alertas 
    function showAlert(message) {
        alert(message);
    }

    // Validacao do formulario

    const loginForm = document.querySelector('form[action="entrar.php"]');
          if(loginForm) {

            loginForm.addEventListener('submit', function(event) {
                const nome = loginForm.querySelector('input[name="nome"]').value;

                const senha = loginForm.querySelector('input[name="senha"]').value;

                if(nome === '' || senha === '') {
                    showAlert('Por favor , preencha todos os campos. ');

                    event.preventDefault();
                }
            });
          }
          // Validacao do Fomulario do registro

          const registroForm = document.querySelector('form[action="registro.php"]');
              
              if(registroForm) {

                registroForm.addEventListener('submit', function(event) {

                    const nome = registroForm.querySelector('input[name="nome"]').value;
                    const senha = registroForm.querySelector('input[name="senha"]').value;
                    const categoria = registroForm.querySelector('select[name="categoria"]').value;

                    if(nome === '' || senha === '' || categoria === '') {
                        showAlert('Por favor, preencha todos os campos. ');

                        event.preventDefault();
                    }

                })
              }
})

</script>

<?php

session_start();
include("bancoDados.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {

    $nome = $_POST['nome'];
    $senha = password_hash($_POST['senha'], PASSWORD_BCRYPT);
    $categoria = $_POST['categoria'];

    $sql = "INSERT INTO utilizadores (nomeUtilizador, senha, categoria) VALUES ('$nome', '$senha', '$categoria')";

    if($conexao -> query($sql) === TRUE) {
        echo "Utilizador registrado com sucesso!";
    } else {
        echo "Erro: " . $sql . " <br>" . $conexao -> error;
    }
}

?>


</body>
</html>