<?php
include 'database.php'; // Certifique-se de que este arquivo contém a conexão com $conn
session_start();

// Verificar permissões do usuário (descomentar se necessário)
/*
if ($_SESSION['tipo_usuario'] !== 'admin' && $_SESSION['tipo_usuario'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}
*/

// Buscar rotas disponíveis
$sqlRota = "SELECT id, ponto_partida, ponto_destino FROM rota";
$RotaResult = mysqli_query($conn, $sqlRota);

// Buscar motoristas e cobradores disponíveis
$sqlUsuarios = "SELECT id, nome FROM usuarios WHERE tipo_usuario IN ('motorista', 'cobrador')";
$usuariosResult = mysqli_query($conn, $sqlUsuarios);

// Buscar veículos disponíveis
$sqlVeiculos = "SELECT id, tipo_veiculo, modelo, matricula, disponiveis FROM viaturas WHERE disponiveis = 1";
$veiculosResult = mysqli_query($conn, $sqlVeiculos);

// Processar o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitizar os dados recebidos
    $usuarioId = mysqli_real_escape_string($conn, $_POST['usuario_id']);
    $veiculoId = mysqli_real_escape_string($conn, $_POST['viatura_id']);
    $rotaId = mysqli_real_escape_string($conn, $_POST['rota_id']);
    $dataViagem = mysqli_real_escape_string($conn, $_POST['data_viagem']);
    $horaInicio = mysqli_real_escape_string($conn, $_POST['hora_inicio']);
    $horaFim = mysqli_real_escape_string($conn, $_POST['hora_fim']);

    // Validar se o veículo está disponível
    $sqlValidarVeiculo = "SELECT * FROM viaturas WHERE id = '$veiculoId' AND disponivel = 1";
    $validarVeiculoResult = mysqli_query($conn, $sqlValidarVeiculo);

    if (mysqli_num_rows($validarVeiculoResult) > 0) {
        // Inserir os dados na tabela tarefas
        $sql = "
            INSERT INTO tarefas (usuario_id, viatura_id, rota_id, data_viagem, hora_inicio, hora_fim) 
            VALUES ('$usuarioId', '$veiculoId', '$rotaId', '$dataViagem', '$horaInicio', '$horaFim')
        ";
        
        if (mysqli_query($conn, $sql)) {
            echo "Viagem agendada com sucesso!";
        } else {
            echo "Erro ao agendar viagem: " . mysqli_error($conn);
        }
    } else {
        echo "Erro: O veículo selecionado não está disponível.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Viagem</title>
    <link rel="stylesheet" type="text/css" href="estilo12991.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Agendar Viagem</h1>
        <form action="" method="POST">
            <!-- Seleção de Motorista ou Cobrador -->
            <div class="form-group">
                <label for="usuario_id">Motorista ou Cobrador</label>
                <select name="usuario_id" class="form-control" required>
                    <option value="">Selecione...</option>
                    <?php while ($row = mysqli_fetch_assoc($usuariosResult)): ?>
                        <option value="<?= htmlspecialchars($row['id']); ?>">
                            <?= htmlspecialchars($row['nome']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Seleção de Veículo -->
            <div class="form-group">
                <label for="viatura_id">Veículo</label>
                <select name="viatura_id" class="form-control" required>
                    <option value="">Selecione...</option>
                    <?php while ($row = mysqli_fetch_assoc($veiculosResult)): ?>
                        <option value="<?= htmlspecialchars($row['id']); ?>">
                            <?= htmlspecialchars($row['matricula']); ?> - <?= htmlspecialchars($row['tipo_veiculo']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Seleção de Data e Horários -->
            <div class="form-group">
                <label for="data_viagem">Data da Viagem</label>
                <input type="date" name="data_viagem" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="hora_inicio">Hora de Início</label>
                <input type="time" name="hora_inicio" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="hora_fim">Hora de Fim</label>
                <input type="time" name="hora_fim" class="form-control" required>
            </div>

            <!-- Seleção de Rota -->
            <div class="form-group">
                <label for="rota_id">Rota</label>
                <select name="rota_id" class="form-control" required>
                    <option value="">Selecione...</option>
                    <?php while ($row = mysqli_fetch_assoc($RotaResult)): ?>
                        <option value="<?= htmlspecialchars($row['id']); ?>">
                            <?= htmlspecialchars($row['ponto_partida']); ?> → <?= htmlspecialchars($row['ponto_destino']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Botão de Envio -->
            <button type="submit" class="btn btn-primary mt-3">Agendar</button>
        </form>
    </div>
</body>
</html>
