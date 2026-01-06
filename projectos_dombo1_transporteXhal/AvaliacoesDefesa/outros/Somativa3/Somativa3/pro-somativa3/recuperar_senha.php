<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
}

?>

</head>
<body>

<div class="principal">

<h2> Recuperar Senha </h2>

<form action="" method="post">

<label for="email_ou_telefone"> Email ou Numero: </label>
<input type="text" name="email_ou_numero" id="email_ou_numero" required>

<button type="submit"> Enviar </button>

</form>

</div>


<?php

include("bancoDadosConect.php");

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email_telefone = $_POST['email_ou_telefone'];

    $sql = "SELECT id FROM utilizadores WHERE email = '$email_telefone' OR telefone ='$email_telefone'";
    $result = $conexao -> query($sql);

    if($result -> num_rows > 0) {

        // Aqui pode implementar o envio de um email ou SMS com um link para redifinir a senha

        echo "Instrucoes para redifinir a senha forao enviadas. ";
    } else {

        echo "Email ou Numero de telefone/celular nao encotrado. ";
}
}


?>


</body>
</html>