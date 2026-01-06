<?php
include("bancoDadosConect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produto_id = $_POST['produto_id'];
    $quantidade = $_POST['quantidade'];

    $sql = "UPDATE produtos SET quantidade = quantidade - $quantidade WHERE id = $produto_id";

    if ($conexao->query($sql) === TRUE) {
        echo "Produto retirado com sucesso!";
    } else {
        echo "Erro: " . $sql . "<br>" . $conexao->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retirar Produtos</title>
    <?php
    $incluirEstilos = true;

    if ($incluirEstilos) {
        echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
    }
    ?>
</head>
<body>

<h1>Retirar Produtos</h1>

<form action="retirar_produtos.php" method="post">

    <label for="produto_id">Produto</label>
    <select id="produto_id" name="produto_id" required>
        <option value="">Selecione um produto</option>
        <?php
        // Buscar produtos do banco de dados
        $sql = "SELECT id, nome FROM produtos";
        $result = $conexao->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['id'] . "'>" . $row['nome'] . "</option>";
            }
        } else {
            echo "<option value=''>Nenhum produto encontrado</option>";
        }
        ?>
    </select>

    <label for="quantidade">Quantidade:</label>
    <input type="number" id="quantidade" name="quantidade" required>

    <button type="submit">Retirar</button>

</form>

<p><a href="inicial.php">Voltar à Página Inicial</a></p>

<?php include("footer.php"); ?>

</body>
</html>