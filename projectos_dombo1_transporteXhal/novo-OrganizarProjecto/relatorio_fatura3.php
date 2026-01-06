<?php
// Inclui o arquivo de conexão com o banco de dados
include 'database.php';

// Consulta SQL para obter informações detalhadas de viaturas, passageiros e faturamento
$sql = "
    SELECT 
        v.id AS viatura_id, 
        v.modelo, 
        v.tipo_veiculo, 
        v.cor, 
        v.capacidade, 
        u.nome AS motorista, 
        COUNT(r.id) AS total_passageiros, 
        SUM(r.preco) AS faturamento
    FROM reserva r
    JOIN viaturas v ON r.viatura_id = v.id
    JOIN usuarios u ON v.motorista_id = u.id
    WHERE r.status = 'confirmada'
    GROUP BY v.id, v.modelo, v.tipo_veiculo, v.cor, v.capacidade, u.nome
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Reservas Confirmadas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    <h1>Relatório de Reservas Confirmadas</h1>

    <table>
        <thead>
            <tr>
                <th>Viatura</th>
                <th>Tipo de Veículo</th>
                <th>Cor</th>
                <th>Capacidade</th>
                <th>Motorista</th>
                <th>Total de Passageiros</th>
                <th>Faturamento (MZN)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Verifica se há resultados e exibe os dados
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['modelo']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['tipo_veiculo']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['cor']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['capacidade']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['motorista']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['total_passageiros']) . "</td>";
                    echo "<td>" . number_format($row['faturamento'], 2, ',', '.') . "</td>";
                    echo "</tr>";
                }
            } else {
                // Caso não existam dados confirmados
                echo "<tr><td colspan='7'>Nenhuma reserva confirmada encontrada.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
