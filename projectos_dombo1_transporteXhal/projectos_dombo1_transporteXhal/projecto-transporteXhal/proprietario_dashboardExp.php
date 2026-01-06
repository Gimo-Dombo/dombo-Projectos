<?php
include 'db.php';
session_start();

// Verificar se o usuário é proprietário
/* if ($_SESSION['tipo'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}
    

// Verificar se o usuário está logado
if (!isset($_SESSION['utilizador_id'])) {
    header('Location: login22.php');
    exit();
}
*/

// Obter veículos do proprietário
$sqlVeiculos = "SELECT * FROM viaturas WHERE proprietario_id"; // = {$_SESSION['utilizador_id']}";
$veiculosResult = mysqli_query($mysqli, $sqlVeiculos);

// Obter tarefas do proprietário
$sqlTarefas = "SELECT tarefas.*, usuarios.nome, viaturas.matricula FROM tarefas 
               JOIN usuarios ON tarefas.usuario_id = usuarios.id 
               JOIN viaturas ON tarefas.viatura_id = viaturas.id
               WHERE viaturas.proprietario_id"; // = {$_SESSION['utilizador_id']}";
$tarefasResult = mysqli_query($mysqli, $sqlTarefas);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Proprietário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Dashboard do Proprietário</h1>

        <!-- Seção de Veículos -->
        <h2>Meus Veículos</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Tipo</th>
                    <th>Capacidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($veiculosResult)): ?>
                    <tr>
                        <td><?= $row['matricula']; ?></td>
                        <td><?= $row['tipo_veiculo']; ?></td>
                        <td><?= $row['capacidade']; ?></td>
                        <td>
                            <a href="editar_veiculo.php?id=<?= $row['id']; ?>">Editar</a> | 
                            <a href="remover_veiculo.php?id=<?= $row['id']; ?>">Remover</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Seção de Tarefas -->
        <h2>Tarefas Agendadas</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Rota</th>
                    <th>Data</th>
                    <th>Início</th>
                    <th>Fim</th>
                    <th>Status</th>
                    <th>Veículo</th>
                    <th>Motorista</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($tarefasResult)): ?>
                    <tr>
                        <td><?= $row['rota']; ?></td>
                        <td><?= $row['data_viagem']; ?></td>
                        <td><?= $row['hora_inicio']; ?></td>
                        <td><?= $row['hora_fim']; ?></td>
                        <td><?= $row['status']; ?></td>
                        <td><?= $row['matricula']; ?></td>
                        <td><?= $row['nome']; ?></td>
                        <td>
                            <a href="alterar_status.php?id=<?= $row['id']; ?>">Alterar Status</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
