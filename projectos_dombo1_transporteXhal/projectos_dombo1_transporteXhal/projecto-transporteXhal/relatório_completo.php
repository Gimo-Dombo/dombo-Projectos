<?php
include 'db.php';
session_start();

// Verificar se o usuário é administrador
/* if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'administrador') {
    header('Location: index1.php');
    exit();
}
*/

// Obter informações completas
$sql = "
    SELECT 
        v.modelo AS viaturas,
        v.tipo_veiculo,
        u1.rota_partida AS usuarios,
        u2.rota_partida AS usuarios,
        r.rota_partida AS rota,
        r.cor_faixa
    FROM viaturas v
    LEFT JOIN usuarios u1 ON v.motorista = u1.id
    LEFT JOIN usuarios u2 ON v.cobrador = u2.id
    LEFT JOIN rota r ON v.rota_id = r.id
";
$result = $mysqli->query($sql);
?>

   <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Completo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Relatório Completo</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Veículo</th>
                    <th>Tipo</th>
                    <th>Motorista</th>
                    <th>Cobrador</th>
                    <th>Rota</th>
                    <th>Faixa</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['modelo']); ?></td>
                        <td><?= htmlspecialchars($row['tipo_veiculo']); ?></td>
                        <td><?= htmlspecialchars($row['motorista']); ?></td>
                        <td><?= htmlspecialchars($row['cobrador']); ?></td>
                        <td><?= htmlspecialchars($row['rota_partida']); ?></td>
                        <td><?= htmlspecialchars($row['cor_faixa']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body  