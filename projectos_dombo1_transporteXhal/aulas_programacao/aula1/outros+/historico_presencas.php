<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['patrao', 'gerente']);

$funcionarios = $mysqli->query("SELECT id, nome FROM usuarios WHERE cargo IN ('gerente', 'funcionario-plus', 'funcionario-balcao', 'funcionario-interacao')");

$filtro_funcionario = $_GET['funcionario_id'] ?? '';
$filtro_data = $_GET['data'] ?? '';

$query = "SELECT p.*, u.nome FROM presencas p 
          JOIN usuarios u ON p.funcionario_id = u.id
          WHERE 1=1";

if ($filtro_funcionario) {
    $query .= " AND funcionario_id = " . (int)$filtro_funcionario;
}
if ($filtro_data) {
    $query .= " AND data = '" . $mysqli->real_escape_string($filtro_data) . "'";
}

$query .= " ORDER BY data DESC";
$resultado = $mysqli->query($query);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Presenças</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px; border: 1px solid #ccc; text-align: center; }
    </style>
</head>
<body>
    <h1>Histórico de Presenças</h1>

    <form method="get">
        <label>Funcionário:
            <select name="funcionario_id">
                <option value="">Todos</option>
                <?php while($f = $funcionarios->fetch_assoc()): ?>
                    <option value="<?= $f['id'] ?>" <?= $filtro_funcionario == $f['id'] ? 'selected' : '' ?>>
                        <?= $f['nome'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </label>

        <label>Data:
            <input type="date" name="data" value="<?= htmlspecialchars($filtro_data) ?>">
        </label>

        <button type="submit">Filtrar</button>
    </form>

    <table>
        <tr>
            <th>Data</th>
            <th>Funcionário</th>
            <th>Entrada</th>
            <th>Saída</th>
            <th>Tipo</th>
        </tr>
        <?php while ($linha = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($linha['data'])) ?></td>
                <td><?= htmlspecialchars($linha['nome']) ?></td>
                <td><?= $linha['hora_entrada'] ?: '-' ?></td>
                <td><?= $linha['hora_saida'] ?: '-' ?></td>
                <td><?= ucfirst($linha['tipo'] ?? 'normal') ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
