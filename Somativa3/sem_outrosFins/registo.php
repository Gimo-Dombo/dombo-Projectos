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

<h2> Cadastro de Trabalhadores </h2>

<form action="registos.php" method="post">

<label for="nome"> Nome: </label>
<input type="text" id="nome" name="nome" required>

<label for="apelido"> Apelido: </label>
<input type="text" id="apelido" name="apelido" required>

<label for="nome_utilizador"> Nome do Utilizador: </label>
<input type="text" id="nome_utilizador" name="nome_utilizador" required>

<label for="email"> Email: </label>
<input type="email" id="email" name="email" required>

<label for="telefone"> Telefone/Celular: </label>
<input type="text" id="telefone" name="telefone" placeholder="+258">

<label for="funcao"> Funcao: </label>
<input type="text" id="funcao" name="funcao" placeholder="Sua tarefa na empresa" required>

<select name="categoria" id="categoria" name="categoria">
    <option value="funcionario" default> Funcionario</option>
    <option value="administrador"> Administrador </option>
</select>

<label for="senha"> Senha: </label>
<input type="password" id="senha" name="senha" required>

<label for="senha_confirm"> Confirmar Senha: </label>
<input type="password" id="senha_confirm" name="senha_confirm" required>

<button type="submit"> Registar </button>

</form>
</div>




</body>
</html>