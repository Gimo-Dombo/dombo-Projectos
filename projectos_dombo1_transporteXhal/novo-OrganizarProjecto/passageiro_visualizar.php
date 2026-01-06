<?php
include 'database.php'; // Conexão com o banco de dados
session_start();

// Verificar se o usuário está autenticado
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'passageiro') {
    header('Location: login22.php');
    exit();
}

// Consulta para buscar as viaturas, motoristas, cobradores e rotas
$sqlViaturas = "
    SELECT v.id, v.modelo, v.matricula, r.ponto_partida, r.ponto_destino, u_motorista.nome AS motorista, u_cobrador.nome AS cobrador
    FROM viaturas v
    JOIN tarefas t ON v.id = t.viatura_id
    JOIN rota r ON t.rota_id = r.id
    JOIN usuarios u_motorista ON t.usuario_id = u_motorista.id AND u_motorista.tipo_usuario = 'motorista'
    JOIN usuarios u_cobrador ON t.usuario_id = u_cobrador.id AND u_cobrador.tipo_usuario = 'cobrador'
    WHERE v.disponiveis = 1
";

// Executar a consulta
$viaturasResult = mysqli_query($conn, $sqlViaturas);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viaturas Disponíveis</title>
    <link rel="stylesheet" href="estilos.css"> <!-- Link para o CSS -->
</head>
<body>
    <div class="container mt-5">
        <h1>Viaturas Disponíveis</h1>

        <?php if (mysqli_num_rows($viaturasResult) > 0): ?>
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Modelo</th>
                        <th>Matricula</th>
                        <th>Ponto de Partida</th>
                        <th>Ponto de Destino</th>
                        <th>Motorista</th>
                        <th>Cobrador</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($viaturasResult)): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= $row['modelo']; ?></td>
                            <td><?= $row['matricula']; ?></td>
                            <td><?= $row['ponto_partida']; ?></td>
                            <td><?= $row['ponto_destino']; ?></td>
                            <td><?= $row['motorista']; ?></td>
                            <td><?= $row['cobrador']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Não há viaturas disponíveis no momento.</p>
        <?php endif; ?>
    </div>
</body>
</html>
