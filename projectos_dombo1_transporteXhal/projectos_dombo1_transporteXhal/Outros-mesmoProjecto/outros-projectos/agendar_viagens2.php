<?php
include 'db.php'; // Certifique-se de que este arquivo contém a conexão com $mysqli
session_start();

// Verificar permissões do usuário (descomentado, se necessário)
/*
if ($_SESSION['categoria'] !== 'admin' && $_SESSION['categoria'] !== 'proprietario') {
    header('Location: index.php');
    exit();
}
*/

// Buscar rotas disponíveis
$sqlRota = "SELECT id, ponto_partida, ponto_destino, veiculo_id FROM rota";
$RotaResult = mysqli_query($mysqli, $sqlRota);

// Buscar motoristas e cobradores disponíveis
$sqlUsuarios = "SELECT id, nome FROM usuarios WHERE tipo_usuario IN ('motorista', 'cobrador')";
$usuariosResult = mysqli_query($mysqli, $sqlUsuarios);

// Buscar veículos disponíveis
$sqlVeiculos = "SELECT id, tipo_veiculo, modelo, matricula FROM viaturas";
$veiculosResult = mysqli_query($mysqli, $sqlVeiculos);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitizar os dados recebidos
    $usuarioId = mysqli_real_escape_string($mysqli, $_POST['usuario_id']);
    $veiculoId = mysqli_real_escape_string($mysqli, $_POST['viatura_id']);
    $rotaId = mysqli_real_escape_string($mysqli, $_POST['rota_id']);
    $dataViagem = mysqli_real_escape_string($mysqli, $_POST['data_viagem']);
    $horaInicio = mysqli_real_escape_string($mysqli, $_POST['hora_inicio']);
    $horaFim = mysqli_real_escape_string($mysqli, $_POST['hora_fim']);

    // Inserir os dados na tabela tarefas
    $sql = "INSERT INTO tarefas (usuario_id, viatura_id, rota_id, data_viagem, hora_inicio, hora_fim) 
            VALUES ('$usuarioId', '$veiculoId', '$rotaId', '$dataViagem', '$horaInicio', '$horaFim')";
    
    if (mysqli_query($mysqli, $sql)) {
        echo "Viagem agendada com sucesso!";
    } else {
        echo "Erro ao agendar viagem: " . mysqli_error($mysqli);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Viagem</title>
    <link rel="stylesheet" type="text/css" href="estiloss22.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Agendar Viagem</h1>
        <form action="" method="POST">
            <div class="form-group">
                <label for="usuario_id">Motorista ou Cobrador</label>
                <select name="usuario_id" class="form-control" required>
                    <option value="">Selecione...</option>
                    <?php while ($row = mysqli_fetch_assoc($usuariosResult)): ?>
                        <option value="<?= $row['id']; ?>"><?= $row['nome']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="viatura_id">Veículo</label>
                <select name="viatura_id" class="form-control" required>
                    <option value="">Selecione...</option>
                    <?php while ($row = mysqli_fetch_assoc($veiculosResult)): ?>
                        <option value="<?= $row['id']; ?>"><?= $row['matricula']; ?> - <?= $row['tipo_veiculo']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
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
            <div class="form-group">
                <label for="rota_id">Rotas</label>
                <select name="rota_id" class="form-control" required>
                    <option value="">Selecione...</option>
                    <?php while ($row = mysqli_fetch_assoc($RotaResult)): ?>
                        <option value="<?= $row['id']; ?>"><?= $row['ponto_partida']; ?> - <?= $row['ponto_destino']; ?> - <?= $row['veiculo_id']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Agendar</button>
        </form>
    </div>
</body>
</html>
