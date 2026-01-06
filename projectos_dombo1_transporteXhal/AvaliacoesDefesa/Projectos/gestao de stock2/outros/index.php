<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h1> Produtos </h1>

<table>

  <tr>
      <th> Nome </th>
      <th> Descricao </th>
      <th> Preco </th>
      <th> Quantidade </th>
      <th> Alerta </th>
  </tr>

  <?php 
   foreach ($produtos as $produto): 
   ?> 
    <tr>
        <td> <?php $produto['nome'] ?> </td>
        <td> <?php $produto['descricao'] ?> </td>
        <td> <?php $produto['quantidade'] ?> </td>
    </tr>
    <?php endforeach; ?>

</table>


</body>



</body>
</html>