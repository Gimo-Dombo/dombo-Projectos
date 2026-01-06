<?php
session_start();

include("bancoDadosConect.php");

$sql = "SELECT * FROM produtos";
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
    if ($incluirEstilos) {
        echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
    }
    ?>
</head>
<body>

<h1>Produtos Cadastrados</h1>

<table id="tabelaProdutos">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Quantidade</th>
            <th>Disponível</th>
            <th>Selecionar</th>
        </tr>
    </thead>
    <tbody>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['nome'] . "</td>";
            echo "<td>" . $row['preco'] . "</td>";
            echo "<td>" . $row['quantidade'] . "</td>";
            echo "<td>" . ($row['disponivel'] ? 'sim' : 'não') . "</td>";
            echo "<td><input type='checkbox' class='produtoSelecionado' data-id='" . $row['id'] . "'></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>Nenhum Produto encontrado</td></tr>";
    }
    ?>
    </tbody>
</table>

<button onclick="exibirProdutosSelecionados()">Exibir Produtos Selecionados</button> <br> <br>
<button onclick="exibirProdutosProcurados()">Exibir Produtos Mais Procurados</button> <br> <br>
<div id="produtosSelecionados"></div>
<div id="produtosProcurados"></div>

<?php
$incluirScript = true;
if ($incluirScript) {
    echo "<script src='menu.js'></script>";
    echo "<script src='produtosDisponiveis.js'></script>";
}
?>

<p><a href="inicial.php">Voltar à Página Inicial</a></p> <br>

<?php include("footer.php"); ?>

</body>
</html>