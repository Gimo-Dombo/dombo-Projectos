
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php

$incluirEstilos = true;

   if($incluirEstilos) {
    echo "<link rel='stylesheet' type='text/css' href='menu2.css'>";
   }

?>
</head>
<body>
    <div>
<h1> Login </h1>

<form action="login.php" method="post">

<label for="nomeUtilizador_ou_email"> Nome do Utilizador ou Email: </label>
<input type="text" id="nomeUtilizador_ou_email" name="nomeUtilizador_ou_email" required>

<label for="categoria"> Categoria: </label>
<select name="categoria" id="categoria" required>
    <option value="administrador"> Administrador </option>
    <option value="gerente"> Gerente </option>
    <option value="funcionario"> Funcionario </option>
</select>

<label for="senha"> Senha: </label>
<input type="password" id="senha" name="senha" required>

<button type='submit'> Login </button>

</form>


    </div>




<?php
session_start();
include("bancoDadosConect.php");


if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nomeUtilizador = $_POST['nomeUtilizador_ou_email'];
    $senha = $_POST['senha'];
    $categoria = $_POST['categoria'];

    $sql = "SELECT * FROM utilizadores WHERE nome_utilizador = '$nomeUtilizador' AND categoria = '$categoria'";
    $result = $conexao->query($sql);

    if($result->num_rows > 0) {
        $row = $result->fetch_assoc($sql);

        if(password_verify($senha, $row['senha'])) {
            session_start();
            $_SESSION['nomeUtilizador_ou_email'] = $nomeUtilizador;
            $_SESSION['categoria'] = $categoria;

            echo "Login bem sucedido!";

            // Redicionar para a pagina apropiada com base na categoria 
            if($categoria == 'administrador') {

                   header("Location: adminDashboard.php");
              
        }elseif ($row['categoria' == 'gerente']){
            header("Location: gerente_dasboard.php");

        } elseif($row['categoria'] == "funcionario") {

            header("Location: funcionario_dasboard.php");
          
        }
     } else {
          
            echo "Nome do Utilizador/email ou senha invalidos!";
        }  
    }
}



?>

</body>
</html>