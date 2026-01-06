<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Ficheiros</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Gestão de Ficheiros</h1>
        <div id="menu">
            <button onclick="mostrarFormulario('criar')">Criar Ficheiro</button>
            <button onclick="mostrarFormulario('visualizar')">Visualizar Ficheiro</button>
            <button onclick="mostrarFormulario('editar')">Editar Ficheiro</button>
            <button onclick="mostrarFormulario('excluir')">Excluir Ficheiro</button>
        </div>

        <div id="formulario">
            <form id="form" action="processa.php" method="POST">
                <input type="hidden" id="acao" name="acao" value="">
                <div id="campoNome" style="display: none;">
                    <label for="nome">Nome do Ficheiro:</label>
                    <input type="text" id="nome" name="nome" required>
                </div>
                <div id="campoConteudo" style="display: none;">
                    <label for="conteudo">Conteúdo:</label>
                    <textarea id="conteudo" name="conteudo" rows="5"></textarea>
                </div>
                <button type="submit">Executar</button>
            </form>
        </div>
    </div>
    <script src="script.js"></script>
    
</body>
</html>


<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'];
    $nome = $_POST['nome'] ?? null;
    $conteudo = $_POST['conteudo'] ?? null;

    if (empty($nome)) {
        die("Erro: Nome do ficheiro é obrigatório.");
    }

    switch ($acao) {
        case 'criar':
            if (file_exists($nome)) {
                echo "Erro: O ficheiro já existe!";
            } else {
                file_put_contents($nome, $conteudo);
                echo "Ficheiro '$nome' criado com sucesso!";
            }
            break;

        case 'visualizar':
            if (!file_exists($nome)) {
                echo "Erro: O ficheiro não existe!";
            } else {
                echo "<h3>Conteúdo do Ficheiro:</h3>";
                echo "<pre>" . htmlspecialchars(file_get_contents($nome)) . "</pre>";
            }
            break;

        case 'editar':
            if (!file_exists($nome)) {
                echo "Erro: O ficheiro não existe!";
            } else {
                file_put_contents($nome, $conteudo);
                echo "Ficheiro '$nome' editado com sucesso!";
            }
            break;

        case 'excluir':
            if (!file_exists($nome)) {
                echo "Erro: O ficheiro não existe!";
            } else {
                unlink($nome);
                echo "Ficheiro '$nome' excluído com sucesso!";
            }
            break;

        default:
            echo "Erro: Ação inválida!";
    }
}

