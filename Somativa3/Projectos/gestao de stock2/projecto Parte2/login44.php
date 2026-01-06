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
<input type="text" id="nomeUtilizador_ou_email" name="nomeUtilizador" required>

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

include("bancoDadosConect.php");

if($_SERVER['REQUEST_METHOD'] == 'post') {

    $nomeUtilizador = $_POST['nomeUtilizador'];
    $senha = $_POST['senha'];
    $categoria = $_POST['categoria'];

    $sql = "SELECT * FROM utilizadores WHERE nome_utilizador = '$nomeUtilizador'";
    $result = $conexao->query($sql);

    if($result -> num_rows > 0) {
        $row = $result->fetch_assoc();

        if(password_verify($senha, $row['senha'])) {

            session_start();
            $_SESSION['nomeUtilizador'] = $nomeUtilizador;
            $_SESSION['categoria'] = $categoria;
            echo "Login bem sucedido!";


            // Redirecionar para a pagina apropiada com base na categoria 

            if($categoria == 'administrador') {
                header("Location: adminDashboard.php");
            } elseif ($categoria == 'gerente') {
                header("Location: gerente_dashboard.php");
            } elseif ($categoria == 'funcionario') {
                header("Location: funcionario_dashboard.php");
            }
        } else {
            echo " Utilizador nao encotrado!";
        }
    }
}

?>





</body>
</html>