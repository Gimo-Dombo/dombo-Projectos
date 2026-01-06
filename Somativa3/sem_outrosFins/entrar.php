<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php

$incluirEstilos = true;

   if($incluirEstilos) {
    echo "<link rel='stylesheet' type='text/css' href='style.css'>";
   }

?>
</head>
<body>
   
<div class="principal">

<h2>  Entrar </h2>

<form action="login.php" method="post">

<label for="nome_utilizador_ou_email"> Nome do Utilizador ou Email: </label>
<input type="text" id="nome_utilizador_ou_email" name="nome_utilizador_ou_email" required>

<label for="categoria"> categoria: </label>
<select name="categoria" id="categoria">
    <option value="administrador"> Administrador </option>
    <option value="funcionario" default> Funcionario </option>
</select>

<label for="senha"> Senha: </label>
<input type="password" id="senha" name="senha" required>

<button type="submit"> Entrar </button>


</form>

<br>
<a href="recuperar_senha.php"> Esqueceu a Senha? </a>

</div>


</body>
</html>