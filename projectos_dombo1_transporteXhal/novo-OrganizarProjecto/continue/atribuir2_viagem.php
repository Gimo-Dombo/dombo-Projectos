<?php
include 'database.php'; 
session_start();

// Buscar rotas disponíveis associadas às viaturas e motoristas
$sqlRotas = "
    SELECT 
        rota.id AS rota_id, 
        rota.nome_rota, 
        rota.ponto_partida, 
        rota.ponto_destino, 
        viaturas.id AS viatura_id, 
        viaturas.matricula, 
        viaturas.tipo_veiculo, 
        motoristas.id AS motorista_id, 
        motoristas.nome AS motorista_nome
    FROM rota
    JOIN viaturas ON rota.veiculo_id = viaturas.id
    JOIN motoristas ON motoristas.viatura_id = viaturas.id
    WHERE viaturas.disponivel = 1
";
$rotasResult = $mysqli->query($sqlRotas);

// Buscar motoristas disponíveis
$sqlMotoristas = "
    SELECT 
        usuarios.id AS motorista_id, 
        usuarios.nome AS motorista_nome
    FROM usuarios
    WHERE usuarios.tipo_usuario = 'motorista'
";
$motoristasResult = $mysqli->query($sqlMotoristas);

// Verificação da requisição do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioId = $_POST['usuario_id'];
    $viaturaId = $_POST['viatura_id'];
    $rotaId = $_POST['rota_id'];
    $dataViagem = $_POST['data_viagem'];
    $horaInicio = $_POST['hora_inicio'];
    $horaFim = $_POST['hora_fim'];

    // Validar se o motorista e a viatura estão disponíveis
    $sqlCheckDisponibilidade = "
        SELECT * 
        FROM viaturas 
        WHERE id = $viaturaId AND motorista_id = $usuarioId AND disponivel = 1
    ";
    $checkResult = $mysqli->query($sqlCheckDisponibilidade);

    if ($checkResult->num_rows > 0) {
        // Inserir os dados na tabela viagens
        $sqlInsert = "
            INSERT INTO viagens (usuario_id, viatura_id, rota_id, data_viagem, hora_inicio, hora_fim) 
            VALUES ($usuarioId, $viaturaId, $rotaId, '$dataViagem', '$horaInicio', '$horaFim')
        ";
        if ($mysqli->query($sqlInsert)) {
            echo "<div class='alert alert-success'>Viagem agendada com sucesso!</div>";
        } else {
            echo "<div class='alert alert-danger'>Erro ao agendar viagem: " . $mysqli->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Erro: O motorista e a viatura selecionados não estão disponíveis ou não estão associados.</div>";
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
                <label for="motorista_id">Motorista</label>
                <select name="usuario_id" id="motorista_id" class="form-control" required>
                    <option value="">Selecione um motorista...</option>
                    <?php while ($row = $motoristasResult->fetch_assoc()): ?>
                        <option value="<?= $row['motorista_id']; ?>"><?= $row['motorista_nome']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="rota_id">Rota</label>
                <select name="rota_id" id="rota_id" class="form-control" required>
                    <option value="">Selecione uma rota...</option>
                    <?php while ($row = $rotasResult->fetch_assoc()): ?>
                        <option value="<?= $row['rota_id']; ?>">
                            <?= $row['nome_rota']; ?>: <?= $row['ponto_partida']; ?> → <?= $row['ponto_destino']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="viatura_id">Veículo</label>
                <select name="viatura_id" id="viatura_id" class="form-control" required>
                    <?php 
                    $rotasResult->data_seek(0); 
                    while ($row = $rotasResult->fetch_assoc()): ?>
                        <option value="<?= $row['viatura_id']; ?>">
                            <?= $row['matricula']; ?> - <?= $row['tipo_veiculo']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="data_viagem">Data da Viagem</label>
                <input type="date" name="data_viagem" id="data_viagem" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="hora_inicio">Hora de Início</label>
                <input type="time" name="hora_inicio" id="hora_inicio" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="hora_fim">Hora de Fim</label>
                <input type="time" name="hora_fim" id="hora_fim" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Agendar</button>
        </form>
    </div>
</body>
</html>
