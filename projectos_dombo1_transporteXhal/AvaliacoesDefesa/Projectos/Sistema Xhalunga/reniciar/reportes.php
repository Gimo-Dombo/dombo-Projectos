<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>

@charset'utf-8';
body{
    font-family: Arial, Helvetica, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}
.navbar{
    background-color: #333;
    color: #fff;
    padding: 10px 0;
}
.navbar {
    background-color: #333;
    color: #fff;
    padding: 10px 0;
}
.navbar .container{
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.navbar .logo {
    font-size: 24px;
    font-weight: bold;
    color: #fff;
    text-decoration: none;
}
.navbar nav ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
}
.navbar nav ul li {
margin-left: 20px;
}
.navbar nav ul li a {
color: #fff;
text-decoration: none;
padding: 10px 15px;
display: block;
}
.navbar nav ul li a:hover {
    background-color: #575757;
    border-radius: 5px;
}
.container{
    width: 80%;
    margin: auto;
    overflow: hidden;
}
h1 {
    text-align: center;
    margin-top: 20px;
}
.dashboard {
display: flex;
flex-wrap: wrap;
justify-content: space-around;
margin-top: 20px;
}
.card {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    width: 30%;
    margin: 10px;
    padding: 20px;
    text-align: center;
}
.card h2 {
    margin-top: 0;
}
.card p {
    color: #666;
}
.card .btn {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 20px;
    background-color: #333;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
}
.card .btn:hover {
    background-color: #575757;

}
.footer {
    background-color: #333;
    color: #fff;
    text-align: center;
    padding: 10px 0;
    position: fixed;
    bottom: 0;
    width: 100%;
}


    </style>
</head>
<body>

<header class="navbar">
        <nav>
            <a href="xhalungaInc.php"> Home </a>
            <a href="produtos.php"> Produtos </a>
            <a href="faturas.php"> Faturas </a>
            <a href="reportes.php"> Relatorios de Venda </a>


        </nav>
    </header>

    <div class="container">

    <form action="" method="get">

    <select name="periodo" id="periodo">

<option value="diario"> Diario </option>
<option value="semanal"> Semanal </option>
<option value="mensal"> Mensal </option>

    </select>

    <button type="submit"> Gerar Relatorios </button>


    </form>

    <table>

    <tr>
        <th> ID </th>
        <th> Produto </th>
        <th> Quantidade </th>
        <th> Total </th>
        <th> Funcionario </th>
        <th> Data </th>

    </tr>

    <?php while ($row = $faturas -> fetch_assoc()): ?>
        <tr>

        <td> <? = $row['id'] ?> </td>
        <td> <? $row['produto_id'] ?> </td>
        <td> <? $row['quantidade'] ?> </td>
        <td> <? $row['total'] ?> </td>
        <td> <? $row['Trabalhador_nome'] ?> </td>
        <td> <? $row['criado_em'] ?></td>

        </tr>
        <?php endwhile; ?>


    </table>

    </div>

    <?php

session_start();
include("bancoDados.php");

if($_SERVER['categoria'] != 'gerente') {

    echo "Acesso negado!";
    exit;
}

$periodo = $_GET['periodo'] ?? 'dairio';
$date = new DateTime();

switch ($$periodo) {
    case 'semanal':
        $date -> modify('-1 week');
        break;
    case 'mensal':
        $date -> modify('-1 month');
        break;    
    
    default:
        $date-> modify('-1 day');
        break;
}

$sql = "SELECT * FROM faturas WHERE criado_em >= '" . $date -> format('y-m-d H:i:s') . "'";
$faturas = $conexao -> query($sql);



?>


</body>
</html>