<?php

include("bancoDadosConect.php");
/*
session_start();
if($_SESSION['categoria'] != 'administrador') {
    header("Location: login.php");
    exit();
} */

$sql = "SELECT * FROM logs ORDER BY data_hora DESC";
$result = $conexao->query($sql);

?>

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

<h1> Auditoria do Sistema </h1>

<table>
    <thead>
        <tr>
            <th> Data e Hora </th>
            <th> Utilizador </th>
            <th>Acao </th>
        </tr>
    </thead>

    <tbody>

    <?php
if($result->num_rows > 0) {

    while($row = $result->fetch_assoc()) {
       // echo "<tr> <td>" . "$row['data_hora']" . "</td> <td>" . "$row['utilizador']" . "</td> <td>" . "$row['acao']" . "</td> </tr>";
    } 

    } else {
        echo "<tr> <td colspan='3'> Nenhum log encotrado </td> </tr>";
}

?>

    </tbody>

</table>

<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>

</body>
</html>