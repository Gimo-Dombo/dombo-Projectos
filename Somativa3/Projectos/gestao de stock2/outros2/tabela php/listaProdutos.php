<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>

table{
  width: 100%;
  border-collapse: collapse;
}
table, th, td {
  border: 1px solid black;
}
th, td {
  padding: 10px;
  text-align: left;
}

    </style>
</head>
<body>
    
<div>

<h2> Lista de Produtos </h2>

<table>
    <tr>
        <th> Nome </th>
        <th> Preco </th>
        <th> Quantidade </th>
    </tr>

  // Criar nova conexao
  <?php

  include ("tabela.php");

  include("db.php");

  // Selecione dados da tabela 

  $sql = "SELECT nome, preco, quantidade FROM produtos ORDER BY preco ASC";
  $resultado = $conexao ->query($sql);

  if($resultado -> num_rows > 0) {

    // Exsibe dados em cada linha da tabela

    while($row = $resultado -> fetch_assoc()) {
        echo "<tr><td>" . $row['nome'] . "</td><td>" . $row['preco'] . "</td><td>" . $row['quantidade'] . "</td></tr>";

    } 
  } else {
    echo "<tr><td colspan='3'> Nenhum Produto encotrado </td></tr>";

  }

  // Fecha conexao 
  $conexao -> close();
    


?>
</table>

</div>


</body>
</html>