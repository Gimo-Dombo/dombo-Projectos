<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php

$incluirEstilos = true;

   if($incluirEstilos) {
    echo "<link rel='stylesheet' type='text/css' href='styles.css'>";
   }
   ?>
</head>
<body>

<form action="" method="post">

<input type="text" name="nome" placeholder="Digite seu Nome" rquired>
<input type="password" name="senha" placeholder="Insira a senha" required>

<button type="submit"> Entrar </button>

</form>

<?php

include ('bancoDadosConect.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM utilizadores WHERE nome ='$nome'";
    $resultado = mysqli_query($conexao, $sql);
    $utilizador = mysqli_fetch_assoc($resultado);

    if($utilizador && password_verify($senha, $utilizador['senha'])) {
        session_start();
        $_SESSION['utilizador_id'] = $utilizador['id'];
        $_SESSION['categoria'] = $utilizador['categoria'];

        header('Location: menu.php');
    } else {
        echo "Credenciais Invalidas";
    }

}


?>


</body>
</html>