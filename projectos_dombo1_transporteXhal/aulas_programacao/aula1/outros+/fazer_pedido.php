<?php
include 'php/conexao.php'; // Inclui o arquivo de conexão com o banco de dados  


// Ao submeter pedido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mesa = $_POST['mesa'];
    $funcionario = $_POST['funcionario'];
    $pedido_id = null;

    $conn->query("INSERT INTO pedidos (mesa, funcionario) VALUES ('$mesa', '$funcionario')");
    $pedido_id = $conn->insert_id;

    foreach ($_POST['prato'] as $id => $qtd) {
        if ($qtd > 0) {
            $res = $mysqli->query("SELECT preco FROM cardapio_dia WHERE id=$id");
            $preco = $res->fetch_assoc()['preco'];
            $total = $preco * $qtd;
            $mysqli->query("INSERT INTO itens_pedido (pedido_id, tipo, item_id, quantidade, preco_total)
                          VALUES ($pedido_id, 'prato', $id, $qtd, $total)");
        }
    }

    foreach ($_POST['bebida'] as $id => $qtd) {
        if ($qtd > 0) {
            $res = $mysqli->query("SELECT preco FROM cardapio_bar WHERE id=$id");
            $preco = $res->fetch_assoc()['preco'];
            $total = $preco * $qtd;
            $mysqli->query("INSERT INTO itens_pedido (pedido_id, tipo, item_id, quantidade, preco_total)
                          VALUES ($pedido_id, 'bebida', $id, $qtd, $total)");
        }
    }

    echo "<script>alert('Pedido enviado com sucesso!');</script>";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fazer Pedido</title>
    <link rel="stylesheet" href="estilo4.css">
</head>
<body>
    <h1>Fazer Pedido</h1>
    <p>Preencha os detalhes do pedido abaixo:</p>

    <!-- Formulário para fazer pedido -->       
<form method="post">
    <label>Mesa:</label>
    <input type="text" name="mesa" required><br>

    <label>Funcionário:</label>
    <input type="text" name="funcionario" required><br>

    <h3>Pratos do Dia</h3>
    <?php
    $res = $mysqli->query("SELECT * FROM cardapio_dia");
    while ($row = $res->fetch_assoc()) {
        echo "<label>{$row['nome']} ({$row['preco']} MZN)</label>";
        echo "<input type='number' name='prato[{$row['id']}]' min='0'><br>";
    }
    while ($row = $res->fetch_assoc()) {
        echo "<label>{$row['nome']} ({$row['preco']} MZN)</label>";
        echo "<input type='number' name='prato[{$row['id']}]' min='0'><br>";
    }
    ?>

    <h3>Bebidas</h3>
    <?php
    $res = $mysqli->query("SELECT * FROM cardapio_bar");
    while ($row = $res->fetch_assoc()) {
        // Exibe os itens do cardápio do bar
        // Exibe o nome e preço de cada bebida
        echo "<label>{$row['nome']} ({$row['preco']} MZN)</label>";
        echo "<input type='number' name='bebida[{$row['id']}]' min='0'><br>";
    }
    while ($row = $res->fetch_assoc()) {
        echo "<label>{$row['nome']} ({$row['preco']} MZN)</label>";
        echo "<input type='number' name='bebida[{$row['id']}]' min='0'><br>";
    }
    ?>

    <button type="submit">Enviar Pedido</button>
</form>
</body>
</html>
<?php
// Fecha a conexão com o banco de dados
$mysqli->close();
?>
   <?php
// Include the footer file
include 'footer.php';
?>
<?php   
// Include the header file
include 'header.php';
?>
*/