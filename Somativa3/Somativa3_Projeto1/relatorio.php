<?php

include("bancoDadosConect.php");

session_start();
if($_SESSION['categoria'] != 'administrador') {
    header("Location: index.php");
    exit();

} 

$tipo_relatorio = $_POST['tipo_relatorio'];

if($tipo_relatorio == 'diario') {
    $sql = "SELECT * FROM retirada_produtos  WHERE DATE(data_retirada) = CURDATE()";
} elseif($tipo_relatorio == 'semanal') {
    $sql = "SELECT * FROM retirada_produtos WHERE WEEK(data_retirada) WEEK(CURDATE())";
}else {
    $sql = "SELECT * FROM retirada_produtos WHERE MONTH(data_retirada) = MONTH(CURDATE())";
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
    echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
   }

?>

</head>
<body>

<h1> Relatorios detalhados </h1>

<form action="relatorio.php" method="post">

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
            <th> ID do Produto </th>
            <th> ID do Utilizador </th>
            <th> Quantidade </th>
            <th> Data da Retirada </th>
        </tr>
    </thead>
    <tbody>
<?php

if($result -> num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr> <td>" . $row['produto_id'] . "</td> <td>" . $row['utilizador_id'] . "</td> <td>" . $row['quantidade'] . "</td> <td>" . $row['data_retirada'] . "</td> </tr>";
    } 

    } else {
        echo "<tr> <td colspan='4'> Nenhum produto encotrado </td> </tr>";
}

    


?>

    </tbody>
</table>

<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>

<?php include("footer.php"); ?>

</body>
</html>