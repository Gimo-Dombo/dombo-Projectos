<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  

<?php

$servidor = "localhost";
$utilizador = "root";
$senha = "";
$bancoDeDados = "gestaoStock_ferragem";

$conn = mysqli_connect($servidor, $utilizador, $senha, $bancoDeDados);

if(!$conn) {
    die("Conexao falhou: " . mysqli_connect_error());
    
}

?>

</body>
</html>



