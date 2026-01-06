<?php
include 'php/conexao.php';
include 'acesso.php';
// verificarAcesso(['patrao']);

// Consulta para pegar a configuração mais recente
$configQuery = $mysqli->query("SELECT * FROM configuracoes_recrutamento ORDER BY data_criacao DESC LIMIT 1");
$config = $configQuery->fetch_assoc();

// Consulta para o histórico
$historico = $mysqli->query("
    SELECT c.id, c.metodo, r.nome AS recomendacao_nome, c.avaliacao_documental, c.entrevista, c.outros, c.data_criacao
    FROM configuracoes_recrutamento c
    LEFT JOIN recomendacoes r ON c.recomendacao_id = r.id
    ORDER BY c.data_criacao DESC
");

// Consulta para listar recomendações
$recomendacoes = $mysqli->query("SELECT id, nome FROM recomendacoes");
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Configurações de Recrutamento</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
        .container { background: #fff; padding: 20px; border-radius: 8px; max-width: 900px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1, h2 { color: #333; }
        form { margin-bottom: 30px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], textarea, select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        input[type="checkbox"] { margin-right: 5px; }
        button { padding: 10px 20px; background: #007bff; border: none; color: #fff; border-radius: 4px; margin-top: 10px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        .excluir-btn { color: red; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h1>Método de Recrutamento</h1>

    <form action="salvar_configuracao.php" method="post">
        <label for="metodo">Método:</label>
        <input type="text" name="metodo" id="metodo" required>

        <label for="recomendacao">Recomendação:</label>
        <select name="recomendacao_id" id="recomendacao_id" required>
            <option value="">Selecione uma recomendação</option>
            <?php while($row = $recomendacoes->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nome']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>
            <input type="checkbox" name="avaliacao_documental" value="1">
            Avaliação Documental
        </label>
        <label>
            <input type="checkbox" name="entrevista" value="1">
            Entrevista
        </label>

        <label for="outros">Outros:</label>
        <textarea name="outros" id="outros" rows="3"></textarea>

        <button type="submit">Salvar Configuração</button>
    </form>

    <h2>Última Configuração</h2>
    <?php if ($config): ?>
        <p><strong>Método:</strong> <?= htmlspecialchars($config['metodo']) ?></p>
        <p><strong>Recomendação:</strong>
            <?php
            $recId = $config['recomendacao_id'];
            $recRes = $mysqli->query("SELECT nome FROM recomendacoes WHERE id = $recId");
            $recNome = $recRes->fetch_assoc()['nome'] ?? 'N/A';
            echo htmlspecialchars($recNome);
            ?>
        </p>
        <p><strong>Avaliação Documental:</strong> <?= $config['avaliacao_documental'] ? 'Sim' : 'Não' ?></p>
        <p><strong>Entrevista:</strong> <?= $config['entrevista'] ? 'Sim' : 'Não' ?></p>
        <p><strong>Outros:</strong> <?= nl2br(htmlspecialchars($config['outros'])) ?></p>
        <p><strong>Data:</strong> <?= $config['data_criacao'] ?></p>
    <?php else: ?>
        <p>Nenhuma configuração cadastrada.</p>
    <?php endif; ?>

    <h2>Histórico</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Método</th>
            <th>Recomendação</th>
            <th>Avaliação Doc</th>
            <th>Entrevista</th>
            <th>Outros</th>
            <th>Data</th>
            <th>Ações</th>
        </tr>
        <?php while ($row = $historico->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['metodo']) ?></td>
                <td><?= htmlspecialchars($row['recomendacao_nome']) ?></td>
                <td><?= $row['avaliacao_documental'] ? 'Sim' : 'Não' ?></td>
                <td><?= $row['entrevista'] ? 'Sim' : 'Não' ?></td>
                <td><?= htmlspecialchars($row['outros']) ?></td>
                <td><?= $row['data_criacao'] ?></td>
                <td><a class="excluir-btn" href="excluir_configuracao.php?id=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir esta configuração?')">Excluir</a></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
