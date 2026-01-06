
<?php
// Inclui o arquivo de conexão com o banco de dados
include 'database.php';

// Consulta SQL para obter informações de viaturas, passageiros e faturamento
$sql = "SELECT 
            viatura_id, 
            COUNT(*) AS total_passageiros, 
            SUM(preco) AS faturamento,
            passageiro_nome,
            data_reserva,
            data_confirmacao
        FROM reserva 
        WHERE status = 'confirmada' 
        GROUP BY viatura_id, passageiro_nome, data_reserva, data_confirmacao";


$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Reservas</title>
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
                <th>Total de Passageiros</th>
                <th>Faturamento (MZN)</th>
                <th>Nome do Passageiro </th>
                <th>Data da Reserva </th>
                <th>Data da Confirmação da Reserva </th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Verifica se há resultados e exibe os dados
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['viatura_id'] . "</td>";
                    echo "<td>" . $row['total_passageiros'] . "</td>";
                    echo "<td>" . number_format($row['faturamento'], 2, ',', '.') . "</td>";
                    echo "<td>" . $row['passageiro_nome'] . "</td>";
                    echo "<td>" . $row['data_reserva'] . "</td>";
                    echo "<td>" . $row['data_confirmacao'] . "</td>";
                    echo "</tr>";
                }
            } else {
                // Caso não existam dados confirmados
                echo "<tr><td colspan='3'>Nenhuma reserva confirmada encontrada.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
