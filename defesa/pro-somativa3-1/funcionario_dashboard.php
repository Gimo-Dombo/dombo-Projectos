<?php
session_start();
include("bancoDadosConect.php");

if (!isset($_SESSION['categoria']) || $_SESSION['categoria'] != 'funcionario') {
    header("Location: index.php");
    exit();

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
    <title>Funcionario Dashboard</title>
    <?php
    $incluirEstilos = true;
    if ($incluirEstilos) {
        echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
    }
    ?>
</head>
<body>
<header>
    <h1>Bem vindo, <?php echo htmlspecialchars($_SESSION['categoria']); ?></h1>
    <nav>
        <ul>
            <li><a href="inicial.php">Pagina Inicial</a></li>
            <li><a href="cadastro01_produtos.php">Cadastrar Produtos</a></li>
            <li><a href="retirar_produtos.php">Retirar Produtos</a></li>
            <li><a href="sair.php">Sair</a></li>
        </ul>
    </nav>
</header>

<section>
    <h2>Registar Produtos</h2>
    <p>Faca o registo dos produtos</p>
    <form action="cadastro_produtos.php" method="post">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>
        
        <label for="preco">Preco:</label>
        <input type="number" id="preco" name="preco" required>
        
        <label for="quantidade">Quantidade:</label>
        <input type="number" name="quantidade" id="quantidade" required>
        
        <label for="validade">Validade:</label>
        <input type="date" name="validade" id="validade" required>
        
        <label for="tipo_material">Material:</label>
        <select id="tipo_material" name="tipo_material" required>
            <option value="eletrico">Eletricos</option>
            <option value="canalizacao">Canalizacao</option>
            <option value="construcao">Construcao</option>
            <option value="diversos">Outros</option>
        </select>
        
        <label for="disponivel">Disponibilidade:</label>
        <select name="disponivel" id="disponivel">
            <option value="1">Activar</option>
            <option value="0">Inactivo</option>
        </select>
        
        <button type="submit">Cadastrar</button>
    </form>
</section>

<section>
<h2>Retirar Produtos</h2>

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

</section>

<p><a href="inicial.php">Voltar a Pagina Inicial</a></p>

<?php include("footer.php"); ?>
</body>
</html>