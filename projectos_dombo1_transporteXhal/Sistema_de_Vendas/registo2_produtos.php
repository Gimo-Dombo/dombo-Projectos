<?php
include('conexao.php');

// Registrar Produto
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["registrar_produto"])) {
    $nome = $_POST["produtoNome"];
    //$categoria = $_POST["categoriaProduto"];
    $categoria_id = intval($_POST["categoriaProduto"]);  // Garante que é um número inteiro
    $preco = $_POST["produtoPreco"];
    $quantidade = $_POST["produtoQuantidade"];
    $unidade = $_POST["unidadeProduto"];
    $categoria_id = isset($_POST["categoriaProduto"]) ? intval($_POST["categoriaProduto"]) : null;

if ($categoria_id === null) {
    die("<script>alert('Erro: Categoria não foi selecionada!');</script>");
}

// Verificar se a categoria existe
$sql_verifica = "SELECT id FROM categorias WHERE id = '$categoria_id'";
$result = $conn->query($sql_verifica);

if ($result->num_rows == 0) {
    die("<script>alert('Erro: Categoria não existe!');</script>");
}


    $sql = "INSERT INTO produtos (nome, categoria_id, preco, quantidade, unidade) 
            VALUES ('$nome', '$categoria_id', '$preco', '$quantidade', '$unidade')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Produto registrado com sucesso!');</script>";
    } else {
        echo "<script>alert('Erro ao registrar produto!');</script>";
    }
}

// Verificar se a categoria existe
$sql_verifica = "SELECT id FROM categorias WHERE id = '$categoria_id'";
$result = $conn->query($sql_verifica);

if ($result->num_rows == 0) {
    die("<script>alert('Erro: Categoria não existe!');</script>");
}


// Registrar Venda
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["registrar_venda"])) {
    $produto_id = $_POST["produtoVenda"];
    $quantidade = $_POST["quantidadeVenda"];
    $usuario_id = $_POST["usuarioId"];

    $sql = "SELECT * FROM produtos WHERE id = '$produto_id'";
    $result = $conn->query($sql);
    $produto = $result->fetch_assoc();

    if ($produto && $produto["quantidade"] >= $quantidade) {
        $preco_total = $produto["preco"] * $quantidade;

        // Registrar venda
        $sql = "INSERT INTO vendas (produto_id, quantidade, preco_total, usuario_id) 
                VALUES ('$produto_id', '$quantidade', '$preco_total', '$usuario_id')";
        $conn->query($sql);

        // Atualizar estoque
        $nova_quantidade = $produto["quantidade"] - $quantidade;
        $sql_update = "UPDATE produtos SET quantidade = '$nova_quantidade' WHERE id = '$produto_id'";
        $conn->query($sql_update);

        echo "<script>alert('Venda registrada com sucesso!');</script>";
    } else {
        echo "<script>alert('Quantidade insuficiente!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Produtos</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 500px;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }
        h1, h2 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
        }
        input, select, button {
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #28a745;
            color: white;
            font-size: 16px;
            cursor: pointer;
            border: none;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Gestão de Produtos</h1>

    <!-- Formulário de Registro de Produto -->
    <section>
        <h2>Registrar Produto</h2>
        <form method="POST" action="registo2_produtos.php">
    <label>Nome do Produto:</label>
    <input type="text" name="produtoNome" required>

    <label>Categoria:</label>
    <select name="categoriaProduto" required>
    <?php
        include 'config.php'; // Certifique-se de incluir a conexão com o banco
        $sql_categorias = "SELECT id, nome FROM categorias";
        $result = $conn->query($sql_categorias);
        while ($row = $result->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['nome']}</option>";
        }
        ?>
    </select>

    <label>Preço:</label>
    <input type="number" name="produtoPreco" required>

    <label>Quantidade:</label>
    <input type="number" name="produtoQuantidade" required>

    <label>Unidade:</label>
    <select name="unidadeProduto" required>
        <option value="kg">kg</option>
        <option value="gramas">gramas</option>
        <option value="litros">litros</option>
        <option value="mililitros">mililitros</option>
        <option value="unidade">unidade</option>
        <option value="caixa">caixa</option>
        <option value="embalagem">embalagem</option>
    </select>

    <button type="submit">Registrar Produto</button>
</form>

    </section>

    <hr>

    <!-- Formulário de Registro de Venda -->
    <section>
        <h2>Registrar Venda</h2>
        <form method="POST">
            <label>Produto:</label>
            <select name="produtoVenda" id="produtoVenda" required>
                <?php
                $sql = "SELECT * FROM produtos";
                $result = $conn->query($sql);
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row['id']}' data-unidade='{$row['unidade']}'>{$row['nome']} - {$row['unidade']}</option>";
                }
                ?>
            </select>

            <label>Unidade:</label>
            <select name="unidadeVenda" id="unidadeVenda" required></select>

            <label>Quantidade:</label>
            <input type="number" name="quantidadeVenda" required>

            <label>Usuário ID:</label>
            <input type="number" name="usuarioId" required>

            <button type="submit" name="registrar_venda">Registrar Venda</button>
        </form>
    </section>
</div>

<script>
    $(document).ready(function () {
        function atualizarUnidades() {
            let categoria = $('#categoriaProduto').val();
            let unidades = {
                1: ['kg', 'gramas', 'caneca', 'copo'],
                2: ['litros', 'mililitros', 'caixa', 'embalagem', 'metade-embalagem', 'metade-caixa', 'unidade'],
                3: ['kg', 'unidade', 'caixa']
            };

            let options = unidades[categoria].map(u => `<option value="${u}">${u}</option>`).join('');
            $('#unidadeProduto').html(options);
        }

        $('#categoriaProduto').change(atualizarUnidades);
        atualizarUnidades();

        function atualizarUnidadeVenda() {
            let unidade = $('#produtoVenda option:selected').attr('data-unidade');
            $('#unidadeVenda').html(`<option value="${unidade}">${unidade}</option>`);
        }

        $('#produtoVenda').change(atualizarUnidadeVenda);
        atualizarUnidadeVenda();
    });
</script>

</body>
</html>
