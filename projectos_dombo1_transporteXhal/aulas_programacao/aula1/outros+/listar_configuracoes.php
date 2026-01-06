<?php
include 'php/conexao.php';

$filtro = $_GET['filtro'] ?? '';
$query = "SELECT * FROM configuracoes_recrutamento";
if ($filtro) {
    $query .= " WHERE metodo = '$filtro'";
}
$query .= " ORDER BY data_criacao DESC";
$resultado = $mysqli->query($query);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Lista de Configurações</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #007bff; color: white; }
        select, button { padding: 8px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Configurações de Recrutamento</h2>
    <form method="get">
        <label for="filtro">Filtrar por Método:</label>
        <select name="filtro" onchange="this.form.submit()">
            <option value="">-- Todos --</option>
            <option value="Recomendacao" <?= $filtro == 'Recomendacao' ? 'selected' : '' ?>>Recomendação</option>
            <option value="Repescado" <?= $filtro == 'Repescado' ? 'selected' : '' ?>>Repescado</option>
            <option value="Suplente" <?= $filtro == 'Suplente' ? 'selected' : '' ?>>Suplente</option>
        </select>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Método</th>
            <th>Data</th>
            <th>Detalhes</th>
            <th>Ações</th>
        </tr>
        <?php while($row = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['metodo'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($row['data_criacao'])) ?></td>
            <td><?= $row['outros'] ?></td>
            <td>
                <a href="editar_configuracao.php?id=<?= $row['id'] ?>">Editar</a> |
                <a href="excluir_configuracao.php?id=<?= $row['id'] ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
