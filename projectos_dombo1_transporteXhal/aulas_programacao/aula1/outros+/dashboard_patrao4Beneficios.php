<?php
session_start();

// Verifica se o usuário tem permissão de patrão
/*if (!isset($_SESSION['cargo']) || $_SESSION['cargo'] !== 'patrao') {
    header('Location: acesso_negado.php');
    exit;
} */

include 'php/conexao.php';

$titulo = "Configurações de Benefícios";

// Processamento do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descricao = $mysqli->real_escape_string(trim($_POST['descricao']));
    $valor_maximo = (float) $_POST['valor_maximo'];

    $res = $mysqli->query("SELECT id FROM config_beneficios LIMIT 1");

    if ($res->num_rows > 0) {
        $mysqli->query("UPDATE config_beneficios SET descricao = '$descricao', valor_maximo = $valor_maximo");
    } else {
        $mysqli->query("INSERT INTO config_beneficios (descricao, valor_maximo) VALUES ('$descricao', $valor_maximo)");
    }

    header("Location: dashboard_patrao4Beneficios.php");
    exit;
}

// Carrega configuração existente
$res = $mysqli->query("SELECT * FROM config_beneficios LIMIT 1");
$config = $res->num_rows > 0 ? $res->fetch_assoc() : ['descricao' => '', 'valor_maximo' => 0.0];

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo) ?></title>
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
            margin: 15px 0 5px;
        }
        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            border: none;
            background: #007bff;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .info {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>



<div class="container">
    <h1><?= htmlspecialchars($titulo) ?></h1>

    <div class="info">
        <p><strong>Descrição atual:</strong> <?= nl2br(htmlspecialchars($config['descricao']) ?: 'Nenhuma descrição definida.') ?></p>
        <p><strong>Valor Máximo:</strong> MZN <?= number_format($config['valor_maximo'], 2, ',', '.') ?></p>
    </div>

    <form method="POST">
        <label for="descricao">Descrição dos Benefícios:</label>
        <textarea name="descricao" id="descricao" rows="5" required><?= htmlspecialchars($config['descricao']) ?></textarea>

        <label for="valor_maximo">Valor Máximo:</label>
        <input type="number" name="valor_maximo" id="valor_maximo" value="<?= htmlspecialchars($config['valor_maximo']) ?>" step="0.01" required>

        <button type="submit">Salvar Configurações</button>
    </form>
</div>

</body>
</html>
