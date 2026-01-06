<?php

include("bancoDadosConect.php");
/*
session_start();
if($_SESSION['categoria'] != 'administrador') {
    header("Location: login.php");
    exit();

} */

$tipo_relatorio = $_POST['tipo_relatorio'];

if($tipo_relatorio == 'diario') {
    $sql = "SELECT * FROM produtos  WHERE DATE(data_cadastro) = CURDATE()";
} elseif($tipo_relatorio == 'semanal') {
    $sql = "SELECT * FROM produtos WHERE WEEK(data_cadastro) = WEEK(CURDATE())";
}else {
    $sql = "SELECT * FROM produtos WHERE MONTH(data_cadastro) = MONTH(CURDATE())";
}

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
    echo "<link rel='stylesheet' type='text/css' href='menu2.css'>";
   }

?>

</head>
<body>

<h1> Relatorios detalhados </h1>

<form action="relatorios_detalhados.php" method="post">

<label for="tipo_relatorio"> Tipo de Realotorio: </label>
<select name='tipo_relatorio' id="tipo_relatorio" required>
    <option value="diario" default> Diario </option>
    <option value="semanal"> Semanal </option>
    <option value="mensal"> Mensal </option>
</select>

<button type="submit"> Gerar Relatorios </button>

</form>

<table>
    <thead>
        <tr>
            <th> Nome </th>
            <th> Preco </th>
            <th> Quantidade </th>
            <th> Validade </th>
            <th> Mais Procurados </th>
            <th> Disponivel </th>
        </tr>
    </thead>
    <tbody>
<?php

if($result -> num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr> <td>" . $row['nome'] . "</td> <td>" . $row['preco'] . "</td> <td>" . $row['quantidade'] . "</td> <td>" . $row['validade'] . "</td> <td> . $row['procurados'] . </td><td> . $row['disponivel'] . </td> </tr>";
    } 

    } else {
        echo "<tr> <td colspan='4'> Nenhum produto encotrado </td> </tr>";
}

    


?>

    </tbody>
</table>



</body>
</html>