<?php
include 'acesso.php';
//verificarAcesso(['patrao']);
include 'php/conexao.php';

$titulo = "Configurações de Folgas";
$msg = '';

// Verifica envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dias_folga = (int) ($_POST['dias_folga'] ?? 0);
    $horas_folga = floatval($_POST['horas_folga'] ?? 0);
    $descricao = $mysqli->real_escape_string(trim($_POST['descricao']));
    $data_inicio = $mysqli->real_escape_string(trim($_POST['data_inicio']));
    $data_fim = $mysqli->real_escape_string(trim($_POST['data_fim']));

    // Verifica se já existe configuração
    $res = $mysqli->query("SELECT id FROM config_folgas LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $id = $res->fetch_assoc()['id'];
        $sql = "UPDATE config_folgas SET 
                    dias_folga = $dias_folga, 
                    horas_folga = $horas_folga,
                    descricao = '$descricao', 
                    data_inicio = '$data_inicio',
                    data_fim = '$data_fim',
                    atualizado_em = NOW()
                WHERE id = $id";
        $mysqli->query($sql);
    } else {
        $sql = "INSERT INTO config_folgas 
                    (dias_folga, horas_folga, descricao, data_inicio, data_fim) 
                VALUES 
                    ($dias_folga, $horas_folga, '$descricao', '$data_inicio', '$data_fim')";
        $mysqli->query($sql);
    }

    header("Location: dashboard_patrao6Folgas.php?sucesso=Configuração salva com sucesso.");
    exit;
}

// Carrega dados atuais
$config = [
    'dias_folga' => 0,
    'horas_folga' => 0,
    'descricao' => '',
    'data_inicio' => '',
    'data_fim' => ''
];

$res = $mysqli->query("SELECT * FROM config_folgas LIMIT 1");
if ($res && $res->num_rows > 0) {
    $config = $res->fetch_assoc();
}


?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo) ?></title>
    <link rel="stylesheet" href="estiloFolgas.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f2f2f2;
        }
        .container {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: auto;
        }
        h1 {
            color: #333;
            font-size: 24px;
        }
        label {
            display: block;
            margin-top: 15px;
        }
        input[type="number"],
        input[type="date"],
        textarea {
            width: calc(100% - 20px);
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>    
</head>
<body>


<div class="container">
    <h1><?= $titulo ?></h1>

    <?php if (isset($_GET['sucesso'])): ?>
        <p style="color: green;"><?= htmlspecialchars($_GET['sucesso']) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="dias_folga">Dias de Folga por Mês:</label>
        <input type="number" name="dias_folga" id="dias_folga" value="<?= $config['dias_folga'] ?>" required>

        <label for="horas_folga">Horas de Folga Extras (opcional):</label>
        <input type="number" step="0.5" name="horas_folga" id="horas_folga" value="<?= $config['horas_folga'] ?>">

        <label for="data_inicio">Data de Início:</label>
        <input type="date" name="data_inicio" value="<?= $config['data_inicio'] ?>">

        <label for="data_fim">Data de Fim:</label>
        <input type="date" name="data_fim" value="<?= $config['data_fim'] ?>">

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" rows="4"><?= htmlspecialchars($config['descricao']) ?></textarea>

        <button type="submit">Salvar</button>
    </form>

    <div style="margin-top: 30px; background: #f1f1f1; padding: 15px; border-radius: 10px;">
        <h3>Resumo Atual:</h3>
        <p><strong>Dias:</strong> <?= $config['dias_folga'] ?> dias</p>
        <p><strong>Horas:</strong> <?= $config['horas_folga'] ?> horas</p>
        <p><strong>Início:</strong> <?= $config['data_inicio'] ?: '-' ?></p>
        <p><strong>Fim:</strong> <?= $config['data_fim'] ?: '-' ?></p>
        <p><strong>Descrição:</strong><br> <?= nl2br(htmlspecialchars($config['descricao'])) ?></p>
    </div>
</div>


