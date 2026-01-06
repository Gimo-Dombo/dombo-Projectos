<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Produtos</title>
    <link rel="stylesheet" href="style.css">
    <script src="jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <div class="container">
        <h1>Gestão de Produtos</h1>

        <!-- Formulário de Registro de Produto -->
        <section class="form-section">
            <h2>Registrar Produto</h2>
            <form id="formProduto" action="register_product.php" method="post">
                <label for="produtoNome">Nome do Produto:</label>
                <input type="text" id="produtoNome" required>

                <label for="categoriaProduto">Categoria:</label>
                <select id="categoriaProduto" required>
                    <option value="alimentos">Alimentos</option>
                    <option value="bebidas">Bebidas</option>
                    <option value="outros">Material de Ferragem</option>
                </select>

                <label for="produtoPreco">Preço:</label>
                <input type="number" id="produtoPreco" required>

                <label for="produtoQuantidade">Quantidade:</label>
                <input type="number" id="produtoQuantidade" required>

                <label for="unidadeProduto">Unidade:</label>
                <select id="unidadeProduto" required></select>

                <button type="submit">Registrar Produto</button>
            </form>
        </section>

        <hr>

        <!-- Formulário de Registro de Venda -->
        <section class="form-section">
            <h2>Registar Venda</h2>
            <form id="formVenda" action="register_sale.php" method="post">
                <label for="produtoVenda">Produto:</label>
                <select id="produtoVenda" required></select>

                <label for="unidadeVenda">Unidade:</label>
                <select id="unidadeVenda" required></select>

                <label for="quantidadeVenda">Quantidade:</label>
                <input type="number" id="quantidadeVenda" required>

                <label for="usuarioId">Usuário ID:</label>
                <input type="number" id="usuarioId" required>

                <button type="submit">Registar Venda</button>
            </form>
        </section>
    </div>

    <script src="script.js"></script>
</body>
</html>
