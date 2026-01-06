<?php
include 'acesso.php';
include 'php/conexao.php';
/*
if (!isset($_SESSION['cargo']) || $_SESSION['cargo'] !== 'patrao') {
    header('Location: acesso.php');
    exit;
} */

header('Content-Type: text/html; charset=utf-8');
$titulo = "Configurações de Avaliação";

$mensagem = '';
$config = [
    'criterios' => '',
    'periodicidade' => '',
    'descricao' => ''
];

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'salvar') {
    $criterios = $mysqli->real_escape_string($_POST['criterios'] ?? '');
    $periodicidade = $mysqli->real_escape_string($_POST['periodicidade'] ?? '');
    $descricao = $mysqli->real_escape_string($_POST['descricao'] ?? '');

    $sql = "INSERT INTO configuracoes_avaliacao (criterios, periodicidade, descricao) 
            VALUES ('$criterios', '$periodicidade', '$descricao')";

    if ($mysqli->query($sql)) {
        $mensagem = "✔ Configuração salva com sucesso!";
    } else {
        $mensagem = "❌ Erro ao salvar: " . $mysqli->error;
    }
}

// Processar exclusão
if (isset($_GET['excluir']) && is_numeric($_GET['excluir'])) {
    $idExcluir = intval($_GET['excluir']);
    $sql = "DELETE FROM configuracoes_avaliacao WHERE id = $idExcluir";

    if ($mysqli->query($sql)) {
        $mensagem = "🗑 Configuração excluída com sucesso!";
    } else {
        $mensagem = "❌ Erro ao excluir: " . $mysqli->error;
    }
}

// Última configuração
$result = $mysqli->query("SELECT * FROM configuracoes_avaliacao ORDER BY id DESC LIMIT 1");
if ($result && $result->num_rows > 0) {
    $config = $result->fetch_assoc();
}

// Histórico
$historico = $mysqli->query("SELECT * FROM configuracoes_avaliacao ORDER BY id DESC");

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
            background: #f2f2f2;
            margin: 40px;
        }
        .container {
            background: white;
            padding: 25px;
            max-width: 900px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            font-size: 24px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        textarea, input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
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
        .mensagem {
            margin-top: 15px;
            color: green;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background-color: #e9e9e9;
        }
        .excluir-btn {
            color: red;
            text-decoration: none;
        }
        .excluir-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h1><?= htmlspecialchars($titulo) ?></h1>

    <?php if ($mensagem): ?>
        <p class="mensagem"><?= $mensagem ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="acao" value="salvar">

        <label for="criterios">Critérios de Avaliação:</label>
        <textarea name="criterios" id="criterios" required><?= htmlspecialchars($config['criterios']) ?></textarea>

        <label for="periodicidade">Periodicidade:</label>
        <input type="text" name="periodicidade" id="periodicidade" value="<?= htmlspecialchars($config['periodicidade']) ?>" required>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao" rows="4"><?= htmlspecialchars($config['descricao']) ?></textarea>

        <button type="submit">Salvar Configuração</button>
    </form>

    <?php if ($historico && $historico->num_rows > 0): ?>
        <h2>📜 Histórico de Configurações</h2>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Critérios</th>
                <th>Periodicidade</th>
                <th>Descrição</th>
                <th>Ação</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($row = $historico->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['criterios']) ?></td>
                    <td><?= htmlspecialchars($row['periodicidade']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['descricao'])) ?></td>
                    <td>
                        <a href="?excluir=<?= $row['id'] ?>" class="excluir-btn" onclick="return confirm('Tem certeza que deseja excluir esta configuração?')">Excluir</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p><a href="dashboard_patrao.php">🔙 Voltar ao Dashboard</a></p>
</div>
</body>
</html>

