<?php
include 'acesso.php';
// verificarAcesso(['patrao']);
include 'php/conexao.php';

$titulo = "Configurações de Contratação";
$mensagem = '';
$documentosForm = '';
$documentosSalvos = '';
$dataAtualizacao = '';

// Obter configuração atual
$sql = "SELECT * FROM configuracoes_contratacao LIMIT 1";
$resultado = $mysqli->query($sql);
if ($resultado && $resultado->num_rows > 0) {
    $linha = $resultado->fetch_assoc();
    $documentosSalvos = $linha['documentos'];
    $dataAtualizacao = $linha['atualizado_em'];
    $id_config = $linha['id'];
} else {
    $documentosSalvos = '';
    $dataAtualizacao = '';
    $id_config = null;
}

// Processar envio de formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['salvar'])) {
        $documentosForm = trim($_POST['documentos']);

        if (empty($documentosForm)) {
            $mensagem = "⚠ Por favor, preencha os documentos.";
        } elseif ($documentosForm === $documentosSalvos) {
            $mensagem = "⚠ Nenhuma alteração detectada.";
        } else {
            if ($id_config) {
                $sql = "UPDATE configuracoes_contratacao SET documentos = '" . $mysqli->real_escape_string($documentosForm) . "', atualizado_em = NOW() WHERE id = $id_config";
            } else {
                $sql = "INSERT INTO configuracoes_contratacao (documentos, atualizado_em) VALUES ('" . $mysqli->real_escape_string($documentosForm) . "', NOW())";
            }

            if ($mysqli->query($sql)) {
                $mensagem = "✅ Documentos salvos com sucesso!";
                $documentosSalvos = $documentosForm;
                $dataAtualizacao = date('Y-m-d H:i:s');
            } else {
                $mensagem = "❌ Erro ao salvar: " . $mysqli->error;
            }
        }
    }

    if (isset($_POST['limpar'])) {
        if ($id_config) {
            $sql = "UPDATE configuracoes_contratacao SET documentos = '', atualizado_em = NOW() WHERE id = $id_config";
            if ($mysqli->query($sql)) {
                $mensagem = "🧹 Documentos removidos com sucesso!";
                $documentosSalvos = '';
                $dataAtualizacao = date('Y-m-d H:i:s');
            } else {
                $mensagem = "❌ Erro ao limpar: " . $mysqli->error;
            }
        } else {
            $mensagem = "⚠ Nenhuma configuração para limpar.";
        }
    }
}

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <title><?= $titulo ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef1f4;
            padding: 30px;
        }
        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 25px 35px;
            border-radius: 10px;
            box-shadow: 0 0 10px #bbb;
        }
        h1 {
            color: #333;
        }
        .mensagem {
            margin: 15px 0;
            padding: 10px;
            border-left: 5px solid #007BFF;
            background-color: #f1f8ff;
            color: #004085;
            border-radius: 4px;
        }
        form {
            margin-top: 20px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        textarea {
            width: 100%;
            height: 120px;
            padding: 10px;
            font-size: 14px;
            resize: vertical;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .botoes {
            margin-top: 15px;
        }
        .botoes button {
            padding: 10px 20px;
            margin-right: 10px;
            font-size: 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .botoes .salvar {
            background-color: #28a745;
            color: white;
        }
        .botoes .limpar {
            background-color: #dc3545;
            color: white;
        }
        .exibicao {
            margin-top: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 4px solid #007BFF;
            border-radius: 5px;
        }
        .data {
            color: #555;
            font-size: 13px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1><?= $titulo ?></h1>

    <?php if (!empty($mensagem)): ?>
        <div class="mensagem"><?= $mensagem ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="documentos">Documentos Necessários:</label>
        <textarea name="documentos" id="documentos"><?= htmlspecialchars($documentosSalvos) ?></textarea>
        <div class="botoes">
            <button class="salvar" name="salvar">Salvar</button>
            <button class="limpar" name="limpar" onclick="return confirm('Tem certeza que deseja limpar os documentos?')">Limpar Documentos</button>
        </div>
    </form>

    <div class="exibicao">
        <strong>Status Atual:</strong><br>
        <?php if (!empty($documentosSalvos)): ?>
            <?= nl2br(htmlspecialchars($documentosSalvos)) ?>
        <?php else: ?>
            Nenhum documento configurado.
        <?php endif; ?>

        <?php if (!empty($dataAtualizacao)): ?>
            <div class="data">Última atualização: <?= date('d/m/Y H:i', strtotime($dataAtualizacao)) ?></div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
