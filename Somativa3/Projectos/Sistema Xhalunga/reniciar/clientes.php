<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   
<header class="navbar">

<div class="container">

<a href="#" class="logo" > XhalungaInc </a>

<nav>

<ul>
    <li> <a href="inicial.php"> Dashboard </a></li>
    <li><a href="produtos.php"> Produtos </a></li>
    <li><a href="faturas.php"> Faturas </a></li>
    <li><a href="rportes.php"> Relatorios </a></li>
    <li><a href="clientes.php"> Clientes </a></li>
    <li> <a href="notificacao.php"> Notificacoes </a></li>
</ul>

</nav>

</div>
</header>


<div class="container">

<h1> Gestao de Clientes </h1>

<form action="" method="post">

<input type="text" name="nome" placeholder="Nome" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Telefone" required>
<textarea name="endereco" id="endereco" placeholder="Endereco"></textarea>
<button type="submit"> Adicionar Cliente </button>

</form>

<table>

<tr>

<th> Nome </th>
<th> Email </th>
<th> Telefone </th>
<th> Endereco </th>

</tr>
<?php while ($row = $clientes->fetch_assoc()): ?> 

    <tr>
        <td> <? $row['nome'] ?> </td>
        <td> <? $row['email'] ?> </td>
        <td> <? $row['phone'] ?> </td>
        <td> <? $row['endereco'] ?> </td>
    </tr>

    <?php endwhile; ?> 

</table>

</div>
+




</body>
</html>