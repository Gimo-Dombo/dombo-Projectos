<?php
include 'database.php';
session_start();

// Verificar se o usuário é proprietário e está logado
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}

// Obter veículos do proprietário
$sqlVeiculos = "SELECT * FROM viaturas WHERE proprietario_id = {$_SESSION['usuario_id']}";
$veiculosResult = mysqli_query($conn, $sqlVeiculos);

// Obter tarefas do proprietário
$sqlTarefas = "SELECT tarefas.*, usuarios.nome, viaturas.matricula 
               FROM tarefas 
               JOIN usuarios ON tarefas.usuario_id = usuarios.id 
               JOIN viaturas ON tarefas.viatura_id = viaturas.id
               WHERE viaturas.proprietario_id = {$_SESSION['usuario_id']}";
$tarefasResult = mysqli_query($conn, $sqlTarefas);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Proprietário</title>
    <link rel="stylesheet" href="estilo12990.css">
   <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">  -->
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Dashboard do Proprietário</h1>

        <!-- Seção de Veículos -->
        <section class="mb-5">
            <h2>Meus Veículos</h2>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Matricula</th>
                        <th>Tipo</th>
                        <th>Capacidade</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($veiculosResult)): ?>
                        <tr>
                        <td><?= htmlspecialchars($row['matricula'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['tipo_veiculo']); ?></td>
                            <td><?= htmlspecialchars($row['capacidade']); ?></td>
                            
                            <td>
    <a href="editar_veiculo.php?id=<?= $row['id']; ?>" class="btn btn-editar">Editar</a>
    <a href="remover_veiculo.php?id=<?= $row['id']; ?>" class="btn btn-remover" onclick="return confirm('Tem certeza que deseja remover este veículo?');">Remover</a>
</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

        <!-- Seção de Tarefas -->
        <section>
            <h2>Tarefas Agendadas</h2>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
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
                            <td><?= htmlspecialchars($row['rota'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['data_viagem'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['hora_inicio'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['hora_fim'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['status'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['matricula'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['nome'] ?? ''); ?></td>
                            <td>
    <a href="alterar_status.php?id=<?= $row['id']; ?>" class="btn btn-alterar">Alterar Status</a>
</td>   
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
