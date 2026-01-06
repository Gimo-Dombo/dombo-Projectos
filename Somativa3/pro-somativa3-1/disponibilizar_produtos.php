<?php
include("bancoDadosConect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produto_id = $_POST['produto_id'];

    $sql = "UPDATE produtos SET disponivel = 1 WHERE id = $produto_id";

    if ($conexao->query($sql) === TRUE) {
        echo "Produto disponibilizado com sucesso!";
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
    <title>Disponibilizar Produtos</title>

    <?php
    $incluirEstilos = true;

    if ($incluirEstilos) {
        echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
    }
    ?>
</head>
<body>
    
<h1> Disponibilizar Produtos </h1>

<form action="disponibilizar_produtos.php" method="post">
    <label for="produto_id">Selecione o Produto</label>
    <select id="produto_id" name="produto_id" required>
        <option value="" disabled selected>Selecione um produto</option>
        <?php
        // Consultar produtos cadastrados no banco de dados
        $sql = "SELECT id, nome FROM produtos WHERE disponivel = 0";
        $resultado = $conexao->query($sql);

        if ($resultado->num_rows > 0) {
            // Listar produtos como opções no dropdown
            while ($produto = $resultado->fetch_assoc()) {
                echo "<option value='" . $produto['id'] . "'>" . htmlspecialchars($produto['nome']) . "</option>";
            }
        } else {
            echo "<option value='' disabled>Nenhum produto disponível</option>";
        }
        ?>
    </select>

    <button type="submit">Disponibilizar</button>
</form>

<p><a href="inicial.php">Voltar à Página Inicial</a></p>

<?php include("footer.php"); ?>

</body>
</html>