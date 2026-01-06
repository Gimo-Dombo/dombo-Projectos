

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

if(!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

if($_SESSION['login_attempts'] > 5) {
    die("Muitas tentativas de login. Tente novamente mais tarde.");
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nomeUtilizador = $_POST['nomeUtilizador_ou_email'];
    $senha = $_POST['senha'];
    $categoria = $_POST['categoria'];

    $sql = "SELECT * FROM utilizadores WHERE nome_utilizador = '$nomeUtilizador' AND categoria = '$categoria'";
    $result = $conexao->query($sql);

    if($result->num_rows > 0) {
        $row = $result->fetch_assoc($sql);

        if(password_verify($senha, $row['senha'])) {
            $_SESSION['utilizador_id'] = $row['id'];

            $_SESSION['categoria'] = $row['administrador'];

            $_SESSION['login_attempts'] = 0;
                 header("Location: adminDashboard.php");
        } elseif ($row['categoria' == 'gerente']){
            header("Location: gerente_dasboard.php");

        } elseif($row['categoria'] == "funcionario") {

            header("Location: funcionario_dasboard.php");
          
        } else {
            $_SESSION['login_attempts']++;
            echo "Nome do Utilizador/email ou senha invalidos!";
        }  /*else {
            $_SESSION['login_attempts']++;
            echo "Utilizador nao encotrada! ";
        } */
    }
}


?>

</body>
</html>