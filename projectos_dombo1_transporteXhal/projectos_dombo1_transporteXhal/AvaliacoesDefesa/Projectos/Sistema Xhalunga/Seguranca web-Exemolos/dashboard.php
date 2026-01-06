<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   

<?php


// Autorizacao (Controle de acesso)
session_start();
if(!isset($_SESSION[utilizador_id])) {
    header("Location: login1.php");
    exit();
}

// Inicio da pagina Principal

echo "Bem Vindo a Pagina inicial "



?>


</body>
</html>