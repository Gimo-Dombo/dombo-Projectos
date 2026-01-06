<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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