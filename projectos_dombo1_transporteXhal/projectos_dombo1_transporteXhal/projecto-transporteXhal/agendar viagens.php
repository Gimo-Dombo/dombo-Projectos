<?php
include 'db.php';
session_start();

/* if ($_SESSION['categoria'] !== 'admin' && $_SESSION['categoria'] !== 'proprietario') {
    header('Location: index.php');
    exit();
}
*/

// Buscar motoristas e cobradores disponíveis
$sqlUsuarios = "SELECT id, nome FROM usuarios WHERE tipo_usuario IN ('motorista', 'cobrador')";
$usuariosResult = mysqli_query($mysqli, $sqlUsuarios);

// Buscar veículos disponíveis
$sqlVeiculos = "SELECT id, matricula, tipo_veiculo FROM viaturas";
$veiculosResult = mysqli_query($mysqli, $sqlVeiculos);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioId = $_POST['usuario_id'];
    $veiculoId = $_POST['veiculo_id'];
    $dataViagem = $_POST['data_viagem'];
    $horaInicio = $_POST['hora_inicio'];
    $horaFim = $_POST['hora_fim'];
    $rota = mysqli_real_escape_string($mysqli, $_POST['rota']);

    $sql = "INSERT INTO tarefas (usuario_id, veiculo_id, data_viagem, horario_inicio, horario_fim, rota) 
            VALUES ($usuarioId, $veiculoId, '$dataViagem', '$horaInicio', '$horaFim', '$rota')";
    
    if (mysqli_query($mysqli, $sql)) {
        echo "Viagem agendada com sucesso!";
    } else {
        echo "Erro ao agendar viagem.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Viagem</title>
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
                <label for="veiculo_id">Veículo</label>
                <select name="veiculo_id" class="form-control" required>
                    <option value="">Selecione...</option>
                    <?php while ($row = mysqli_fetch_assoc($veiculosResult)): ?>
                        <option value="<?= $row['id']; ?>"><?= $row['placa']; ?> - <?= $row['tipo']; ?></option>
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
                <label for="rota">Rota</label>
                <input type="text" name="rota" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Agendar</button>
        </form>
    </div>
</body>
</html>