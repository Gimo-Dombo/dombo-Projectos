<?php
session_start();
include("bancoDadosConect.php");

$categoria = isset($_SESSION['categoria']) ? $_SESSION['categoria'] : '';

// Sanitize input
$categoria = $conexao->real_escape_string($categoria);

$sql = "SELECT * FROM utilizadores WHERE categoria ='$categoria'";
$result = $conexao->query($sql);

if (!$result) {
    die("Query failed: " . $conexao->error);
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Produtos</title>
<?php
$incluirEstilos = true;
if ($incluirEstilos) {
    echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
}
?>
</head>
<body>
<header>
    <h1> Bem vindo, <?php echo htmlspecialchars($categoria); ?> </h1>
    <div class="container">
        <div id="branding">
            <h1>Gestão de Estoque</h1>
        </div>
        <nav>
            <ul>
                <li><a href="inicial.php">Pagina Inicial</a></li>
                <li><a href="retirar_produtos.php">Retirar Produtos</a></li>
                <li><a href="verificar_estoque.php">Verificar Estoque</a></li>
                <li><a href="relatorios_detalhados.php">Emitir Relatorios</a></li>
                <li><a href="sair.php">Sair</a></li>
            </ul>
        </nav>
    </div>
</header>

<section id="register-product">
    <div class="container">
        <h1>Cadastro de Produtos</h1>
        <form action="cadastro1_produtos.php" method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="preco">Preço:</label>
            <input type="number" id="preco" name="preco" required>

            <label for="quantidade">Quantidade:</label>
            <input type="number" id="quantidade" name="quantidade" required>

            <label for="validade">Validade:</label>
            <input type="date" id="validade" name="validade" required>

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
    </div>
</section>

<p><a href="inicial.php">Voltar a Pagina Inicial</a></p>
<?php include("footer.php"); ?>
</body>
</html>