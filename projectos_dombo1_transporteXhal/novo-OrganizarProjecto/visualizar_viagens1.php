<?php
include 'database.php'; // Conexão com o banco de dados
session_start();

// Verifique se o usuário está autenticado
/* if (!isset($_SESSION['tipo_usuario']) || !isset($_SESSION['id'])) {
    header('Location: login22.php');
    exit();
}
    */

    if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'motorista') {
        header('Location: login22.php');
        exit();
    }

$tipoUsuario = $_SESSION['tipo_usuario'];
$usuarioId = $_SESSION['usuario_id'];

// Consultas para buscar viagens atribuídas e agendadas
$viagensAtribuidasResult = null;
$viagensAgendadasResult = null;

if ($tipoUsuario === 'motorista' || $tipoUsuario === 'cobrador') {
    // Viagens atribuídas ao motorista ou cobrador
    $sqlViagensAtribuidas = "
        SELECT t.id, r.ponto_partida, r.ponto_destino, v.matricula, t.data_viagem, t.hora_inicio, t.hora_fim, t.status
        FROM tarefas t
        JOIN rota r ON t.rota_id = r.id
        JOIN viaturas v ON t.viatura_id = v.id
        WHERE t.usuario_id = '$usuarioId' AND t.status = 'Atribuída'
    ";

    $viagensAtribuidasResult = mysqli_query($conn, $sqlViagensAtribuidas);

    // Viagens agendadas por outros usuários
    $sqlViagensAgendadas = "
        SELECT t.id, r.ponto_partida, r.ponto_destino, v.matricula, t.data_viagem, t.hora_inicio, t.hora_fim, t.status
        FROM tarefas t
        JOIN rota r ON t.rota_id = r.id
        JOIN viaturas v ON t.viatura_id = v.id
        WHERE t.data_viagem >= CURDATE()
    ";

    $viagensAgendadasResult = mysqli_query($conn, $sqlViagensAgendadas);
} else {
    // Se o tipo de usuário não for válido, redireciona para a página de login
    header('Location: login22.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Viagens</title>
    <link rel="stylesheet" href="estilo129911a.css"> <!-- Link opcional para o CSS -->
</head>
<body>
    <div class="container mt-5">
        <h1>Viagens Atribuídas e Agendadas</h1>

        <!-- Exibir Viagens Atribuídas -->
        <h3>Viagens Atribuídas</h3>
        <?php if ($viagensAtribuidasResult && mysqli_num_rows($viagensAtribuidasResult) > 0): ?>
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ponto de Partida</th>
                        <th>Ponto de Destino</th>
                        <th>Veículo</th>
                        <th>Data</th>
                        <th>Hora Início</th>
                        <th>Hora Fim</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($viagensAtribuidasResult)): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= $row['ponto_partida']; ?></td>
                            <td><?= $row['ponto_destino']; ?></td>
                            <td><?= $row['matricula']; ?></td>
                            <td><?= $row['data_viagem']; ?></td>
                            <td><?= $row['hora_inicio']; ?></td>
                            <td><?= $row['hora_fim']; ?></td>
                            <td><?= $row['status']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Você não tem viagens atribuídas no momento.</p>
        <?php endif; ?>

        <!-- Exibir Viagens Agendadas -->
        <h3>Viagens Agendadas</h3>
        <?php if ($viagensAgendadasResult && mysqli_num_rows($viagensAgendadasResult) > 0): ?>
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ponto de Partida</th>
                        <th>Ponto de Destino</th>
                        <th>Veículo</th>
                        <th>Data</th>
                        <th>Hora Início</th>
                        <th>Hora Fim</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($viagensAgendadasResult)): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= $row['ponto_partida']; ?></td>
                            <td><?= $row['ponto_destino']; ?></td>
                            <td><?= $row['matricula']; ?></td>
                            <td><?= $row['data_viagem']; ?></td>
                            <td><?= $row['hora_inicio']; ?></td>
                            <td><?= $row['hora_fim']; ?></td>
                            <td><?= $row['status']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
    <table>
        <tr>
            <td colspan="8" class="no-data">Não há viagens agendadas no momento.</td>
        </tr>
    </table>
<?php endif; ?>
    </div>
</body>
</html>
