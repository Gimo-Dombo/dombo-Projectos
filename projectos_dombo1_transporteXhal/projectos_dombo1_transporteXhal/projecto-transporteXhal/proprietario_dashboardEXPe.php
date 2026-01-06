<?php
include 'db.php';
session_start();

// Verificar se o usuário está logado e se é proprietário
/*
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}
    */

// Obter o ID do usuário logado
$proprietarioId = $_SESSION['usuario_id'];

// Obter veículos do proprietário
$sqlVeiculos = "SELECT * FROM viaturas WHERE proprietario_id = $proprietarioId";
$veiculosResult = mysqli_query($mysqli, $sqlVeiculos);

// Obter tarefas do proprietário
$sqlTarefas = "SELECT tarefas.*, usuarios.nome, viaturas.matricula 
               FROM tarefas 
               JOIN usuarios ON tarefas.usuario_id = usuarios.id 
               JOIN viaturas ON tarefas.viatura_id = viaturas.id
               WHERE viaturas.proprietario_id = $proprietarioId";
$tarefasResult = mysqli_query($mysqli, $sqlTarefas);

// Obter paragens
$sqlParagens = "SELECT paragens.*, tarefas.rota, viaturas.matricula 
                FROM paragens 
                JOIN tarefas ON paragens.tarefa_id = tarefas.id 
                JOIN viaturas ON tarefas.viatura_id = viaturas.id
                WHERE viaturas.proprietario_id = $proprietarioId";
$paragensResult = mysqli_query($mysqli, $sqlParagens);

// Obter todas as rotas disponíveis
$sqlRotas = "SELECT * FROM rota";
$rotasResult = mysqli_query($mysqli, $sqlRotas);

if (!$veiculosResult || !$tarefasResult || !$paragensResult || !$rotasResult) {
    die("Erro ao carregar dados: " . mysqli_error($mysqli));
}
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
        <?php if (mysqli_num_rows($veiculosResult) > 0): ?>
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
                            <td><?= htmlspecialchars($row['matricula']); ?></td>
                            <td><?= htmlspecialchars($row['tipo_veiculo']); ?></td>
                            <td><?= htmlspecialchars($row['capacidade']); ?></td>
                            <td>
                                <a href="editar_veiculo.php?id=<?= $row['id']; ?>">Editar</a> | 
                                <a href="remover_veiculo.php?id=<?= $row['id']; ?>">Remover</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nenhum veículo registrado.</p>
        <?php endif; ?>

        <!-- Seção de Tarefas -->
        <h2>Tarefas Agendadas</h2>
        <?php if (mysqli_num_rows($tarefasResult) > 0): ?>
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
                            <td><?= htmlspecialchars($row['rota']); ?></td>
                            <td><?= htmlspecialchars($row['data_viagem']); ?></td>
                            <td><?= htmlspecialchars($row['hora_inicio']); ?></td>
                            <td><?= htmlspecialchars($row['hora_fim']); ?></td>
                            <td><?= htmlspecialchars($row['status']); ?></td>
                            <td><?= htmlspecialchars($row['matricula']); ?></td>
                            <td><?= htmlspecialchars($row['nome']); ?></td>
                            <td>
                                <a href="alterar_status.php?id=<?= $row['id']; ?>">Alterar Status</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nenhuma tarefa agendada.</p>
        <?php endif; ?>

        <!-- Seção de Paragens -->
        <h2>Paragens Registradas</h2>
        <?php if (mysqli_num_rows($paragensResult) > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Rota</th>
                        <th>Veículo</th>
                        <th>Localização</th>
                        <th>Estado</th>
                        <th>Horário</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($paragensResult)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['rota']); ?></td>
                            <td><?= htmlspecialchars($row['matricula']); ?></td>
                            <td><?= htmlspecialchars($row['localizacao']); ?></td>
                            <td><?= htmlspecialchars($row['estado']); ?></td>
                            <td><?= htmlspecialchars($row['horario']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nenhuma paragem registrada.</p>
        <?php endif; ?>

        <!-- Formulário para Registrar Paragens -->
        <h2>Registrar Paragem</h2>
        <form action="registrar_paragem.php" method="POST">
            <div class="mb-3">
                <label for="tarefa_id" class="form-label">Tarefa</label>
                <select name="tarefa_id" id="tarefa_id" class="form-select" required>
                    <?php 
                    mysqli_data_seek($tarefasResult, 0); // Resetar o ponteiro do resultado
                    while ($row = mysqli_fetch_assoc($tarefasResult)): ?>
                        <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['rota']); ?> - <?= htmlspecialchars($row['matricula']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="rota_id" class="form-label">Rota</label>
                <select name="rota_id" id="rota_id" class="form-select" required>
                    <?php while ($row = mysqli_fetch_assoc($rotasResult)): ?>
                        <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['ponto_partida']); ?>   -   <?= htmlspecialchars($row['ponto_destino']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="localizacao" class="form-label">Localização</label>
                <input type="text" name="localizacao" id="localizacao" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="estado" class="form-label">Estado</label>
                <select name="estado" id="estado" class="form-select" required>
                    <option value="embarque">Embarque</option>
                    <option value="desembarque">Desembarque</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="horario" class="form-label">Horário</label>
                <input type="time" name="horario" id="horario" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Registrar Paragem</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
