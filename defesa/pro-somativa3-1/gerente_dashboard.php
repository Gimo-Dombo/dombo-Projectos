<?php
include("bancoDadosConect.php");

session_start();
if ($_SESSION['categoria'] != 'gerente') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerente Dashboard</title>
    <?php
    $incluirEstilos = true;
    if ($incluirEstilos) {
        echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
    }
    ?>
</head>
<body>
<header>
    <h1>Bem vindo, <?php echo $_SESSION['categoria']; ?></h1>
    <nav>
        <ul>
            <li><a href="cadastro01_produtos.php">Cadastrar Produtos</a></li>
            <li><a href="verificar_estoque.php">Verificar Estoque</a></li>
            <li><a href="disponibilizar_produtos.php">Disponibilizar Produtos</a></li>
            <li><a href="relatorios_detalhados.php">Emitir Relatórios</a></li>
            <li><a href="sair.php">Sair</a></li>
        </ul>
    </nav>
</header>
<section>
    <h2>Disponibilizar Produtos</h2>
    <p>Aqui você pode disponibilizar produtos</p>
    <form action="disponibilizar_produtos.php" method="post">
        <label for="produto_id">ID do Produto</label>
        <input type="number" id="produto_id" name="produto_id" required>
        <button type="submit">Disponibilizar</button>
    </form>
</section>
<section>
    <h2>Relatórios</h2>
    <p>Aqui você pode emitir relatórios de estoque e vendas</p>
    <form action="relatorios_detalhados.php" method="post">
        <label for="tipo_relatorio">Tipo de Relatório</label>
        <select name="tipo_relatorio" id="tipo_relatorio" required>
            <option value="diario">Diário</option>
            <option value="semanal">Semanal</option>
            <option value="mensal">Mensal</option>
        </select>
        <button type="submit">Gerar Relatórios</button>
    </form>
</section>
<?php
$incluirScript = true;
if ($incluirScript) {
    echo "<script src='produtosDisponiveis.js'></script>";
}
?>
<p><a href="inicial.php">Voltar à Página Inicial</a></p>
<?php include("footer.php"); ?>
</body>
</html>