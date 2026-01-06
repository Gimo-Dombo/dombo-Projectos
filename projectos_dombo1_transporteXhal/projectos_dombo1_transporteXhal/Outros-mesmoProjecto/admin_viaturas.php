<?php
include 'db.php';
session_start();

// Obter as viaturas e seus associados (motoristas, proprietários e cobradores)
$sql = "
    SELECT 
        viaturas.id AS viatura_id,
        viaturas.matricula AS viatura_matricula,
        viaturas.modelo AS viatura_modelo,
        proprietarios.nome AS proprietario_nome,
        motoristas.nome AS motorista_nome,
        cobradores.nome AS cobrador_nome
    FROM viaturas
    LEFT JOIN usuarios AS proprietarios ON viaturas.proprietario_id = proprietarios.id
    LEFT JOIN usuarios AS motoristas ON viaturas.motorista_id = motoristas.id
    LEFT JOIN usuarios AS cobradores ON viaturas.cobrador_id = cobradores.id
";

$result = mysqli_query($mysqli, $sql);

if (!$result) {
    die("Erro na consulta: " . $mysqli->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viaturas Associadas</title>
    <link rel="stylesheet" href="styles11.css">
</head>
<body>
    <div class="container">
        <h1>Viaturas Associadas</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Modelo</th>
                    <th>Proprietário</th>
                    <th>Motorista</th>
                    <th>Cobrador</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['viatura_matricula']); ?></td>
                        <td><?= htmlspecialchars($row['viatura_modelo']); ?></td>
                        <td><?= htmlspecialchars($row['proprietario_nome'] ?? 'Não atribuído'); ?></td>
                        <td><?= htmlspecialchars($row['motorista_nome'] ?? 'Não atribuído'); ?></td>
                        <td><?= htmlspecialchars($row['cobrador_nome'] ?? 'Não atribuído'); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
