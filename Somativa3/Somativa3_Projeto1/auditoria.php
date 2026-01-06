<?php

include("bancoDadosConect.php");
session_start();

if (!isset($_SESSION['utilizador_id']) || $_SESSION['categoria'] !== 'administrador') {
    header('Location: index.php');
    exit();
} 

$sql = "SELECT logs.*, utilizadores.nome_utilizador FROM logs JOIN utilizadores ON logs.utilizador_id = utilizadores.id ORDER BY data_hora DESC";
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
            <th> ID </th>
            <th> Utilizador </th>
            <th>Acao </th>
        </tr>
    </thead>

    <tbody>
        <?php   while($row = $result->fetch_assoc()): ?>
            <tr>
                <td> <?php echo $row['id']; ?> </td>
                <td> <?php echo $row['nome_utilizador']; ?> </td>
                <td> <?php echo $row['acao']; ?> </td>
                <td> <?php echo $row['data_hora']; ?> </td>
            </tr>
            <?php endwhile; ?> 

    </tbody>

</table>

<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>

</body>
</html>