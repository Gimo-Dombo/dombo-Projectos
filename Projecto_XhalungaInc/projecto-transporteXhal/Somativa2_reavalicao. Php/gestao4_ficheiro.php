<?php
// Função para processar o formulário
function processarFormulario()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $acao = $_POST['acao'] ?? null;
        $nome = $_POST['nome'] ?? null;
        $conteudo = $_POST['conteudo'] ?? null;

        if (empty($nome)) {
            echo "<p class='erro'>Erro: O nome do ficheiro é obrigatório.</p>";
            return;
        }

        switch ($acao) {
            case 'criar':
                if (file_exists($nome)) {
                    echo "<p class='erro'>Erro: O ficheiro '$nome' já existe!</p>";
                } else {
                    file_put_contents($nome, $conteudo);
                    echo "<p class='sucesso'>Ficheiro '$nome' criado com sucesso!</p>";
                }
                break;

            case 'visualizar':
                if (!file_exists($nome)) {
                    echo "<p class='erro'>Erro: O ficheiro '$nome' não existe!</p>";
                } else {
                    echo "<h3>Conteúdo do Ficheiro:</h3>";
                    echo "<pre>" . htmlspecialchars(file_get_contents($nome)) . "</pre>";
                }
                break;

            case 'editar':
                if (!file_exists($nome)) {
                    echo "<p class='erro'>Erro: O ficheiro '$nome' não existe!</p>";
                } else {
                    file_put_contents($nome, $conteudo);
                    echo "<p class='sucesso'>Ficheiro '$nome' editado com sucesso!</p>";
                }
                break;

            case 'excluir':
                if (!file_exists($nome)) {
                    echo "<p class='erro'>Erro: O ficheiro '$nome' não existe!</p>";
                } else {
                    unlink($nome);
                    echo "<p class='sucesso'>Ficheiro '$nome' excluído com sucesso!</p>";
                }
                break;

            default:
                echo "<p class='erro'>Erro: Ação inválida!</p>";
        }
    }
}

// Definir a ação atual
$acao = $_POST['acao'] ?? null;

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Ficheiros</title>
    <style>
        <?php
        echo "
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f4f4f4;
        }
        .container {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 90%;
        }
        h1, h3 {
            text-align: center;
            color: #333;
        }
        #menu {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }
        button {
            padding: 10px 20px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        button:hover {
            background: #0056b3;
        }
        form {
            margin-top: 20px;
        }
        form div {
            margin-bottom: 15px;
        }
        label {
            font-weight: bold;
            color: #333;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        textarea {
            resize: vertical;
        }
        .sucesso {
            color: green;
            font-weight: bold;
        }
        .erro {
            color: red;
            font-weight: bold;
        }
        ";
        ?>
    </style>
</head>
<body>
    <div class="container">
        <h1>Gestão de Ficheiros</h1>

        <!-- Menu -->
        <div id="menu">
            <form action="" method="POST">
                <button name="acao" value="criar">Criar Ficheiro</button>
                <button name="acao" value="visualizar">Visualizar Ficheiro</button>
                <button name="acao" value="editar">Editar Ficheiro</button>
                <button name="acao" value="excluir">Excluir Ficheiro</button>
            </form>
        </div>

        <!-- Formulário Dinâmico -->
        <form action="" method="POST">
            <input type="hidden" name="acao" value="<?php echo htmlspecialchars($acao); ?>">
            <?php if ($acao): ?>
                <div>
                    <label for="nome">Nome do Ficheiro:</label>
                    <input type="text" id="nome" name="nome" required>
                </div>
            <?php endif; ?>

            <?php if ($acao === 'criar' || $acao === 'editar'): ?>
                <div>
                    <label for="conteudo">Conteúdo:</label>
                    <textarea id="conteudo" name="conteudo" rows="5"></textarea>
                </div>
            <?php endif; ?>

            <?php if ($acao): ?>
                <button type="submit">Executar</button>
            <?php endif; ?>
        </form>

        <!-- Resultado -->
        <?php processarFormulario(); ?>
    </div>
</body>
</html>