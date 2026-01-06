<?php
// Função para exibir a interface com estilos
function exibirInterface()
{
    echo "
    <!DOCTYPE html>
    <html lang='pt'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Gestão de Ficheiros</title>
        <style>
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
            h1 {
                text-align: center;
                color: #333;
            }
            form {
                display: flex;
                flex-direction: column;
                gap: 15px;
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
            button {
                padding: 10px;
                background: #007bff;
                color: #fff;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                transition: background 0.3s;
            }
            button:hover {
                background: #0056b3;
            }
            .sucesso {
                color: green;
                font-weight: bold;
            }
            .erro {
                color: red;
                font-weight: bold;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>Gestão de Ficheiros</h1>";
}

// Função para processar o menu
function exibirMenu()
{
    echo "
    <form method='POST'>
        <label for='acao'>Escolha uma opção:</label>
        <select name='acao' id='acao' required>
            <option value='' disabled selected>Selecione...</option>
            <option value='criar'>Criar um novo ficheiro</option>
            <option value='visualizar'>Visualizar conteúdo de um ficheiro</option>
            <option value='editar'>Editar um ficheiro</option>
            <option value='excluir'>Excluir um ficheiro</option>
        </select>
        <button type='submit'>Continuar</button>
    </form>";
}

// Função para processar a ação escolhida
function processarAcao()
{
    $acao = $_POST['acao'] ?? null;
    $nome = $_POST['nome'] ?? null;
    $conteudo = $_POST['conteudo'] ?? null;

    if ($acao) {
        switch ($acao) {
            case 'criar':
                if (!$nome) {
                    echo "<p class='erro'>Erro: Nome do ficheiro é obrigatório!</p>";
                } elseif (file_exists($nome)) {
                    echo "<p class='erro'>Erro: O ficheiro '$nome' já existe!</p>";
                } else {
                    file_put_contents($nome, $conteudo);
                    echo "<p class='sucesso'>Ficheiro '$nome' criado com sucesso!</p>";
                }
                break;

            case 'visualizar':
                if (!$nome || !file_exists($nome)) {
                    echo "<p class='erro'>Erro: O ficheiro '$nome' não existe!</p>";
                } else {
                    $conteudo = htmlspecialchars(file_get_contents($nome));
                    echo "<h3>Conteúdo do Ficheiro:</h3><pre>$conteudo</pre>";
                }
                break;

            case 'editar':
                if (!$nome || !file_exists($nome)) {
                    echo "<p class='erro'>Erro: O ficheiro '$nome' não existe!</p>";
                } else {
                    file_put_contents($nome, $conteudo);
                    echo "<p class='sucesso'>Ficheiro '$nome' editado com sucesso!</p>";
                }
                break;

            case 'excluir':
                if (!$nome || !file_exists($nome)) {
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

// Função para exibir o formulário com base na ação
function exibirFormulario()
{
    $acao = $_POST['acao'] ?? null;

    if ($acao) {
        echo "
        <form method='POST'>
            <input type='hidden' name='acao' value='$acao'>
            <label for='nome'>Nome do Ficheiro:</label>
            <input type='text' id='nome' name='nome' required>";

        if ($acao === 'criar' || $acao === 'editar') {
            echo "
            <label for='conteudo'>Conteúdo:</label>
            <textarea id='conteudo' name='conteudo' rows='5'></textarea>";
        }

        echo "<button type='submit'>Executar</button>
        </form>";
    }
}

// Início do programa
exibirInterface();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['acao'])) {
        exibirMenu();
    } else {
        processarAcao();
        exibirFormulario();
    }
} else {
    exibirMenu();
}

echo "
        </div>
    </body>
    </html>";
?>