<?php
include 'database.php'; 
session_start();

// Buscar rotas disponíveis associadas às viaturas e motoristas
$sqlRotas = "
    SELECT 
        r.id AS rota_id, 
        r.nome_rota, 
        r.ponto_partida, 
        r.ponto_destino, 
        v.id AS viatura_id, 
        v.matricula, 
        v.tipo_veiculo, 
        m.id AS motorista_id, 
        m.nome AS motorista_nome
    FROM rota r
    JOIN viaturas v ON r.veiculo_id = v.id
    LEFT JOIN motoristas m ON m.viatura_id = v.id
    WHERE v.disponiveis = '1'
";

$rotasResult = $conn->query($sqlRotas);
if (!$rotasResult) {
    die("Erro na consulta de rotas: " . $conn->error);
}

// Buscar motoristas disponíveis
$sqlMotoristas = "
    SELECT 
        usuarios.id AS motorista_id, 
        usuarios.nome AS motorista_nome
    FROM usuarios
    WHERE usuarios.tipo_usuario = 'motorista'
";
$motoristasResult = $conn->query($sqlMotoristas);
if (!$motoristasResult) {
    die("Erro na consulta de motoristas: " . $conn->error);
}

// Processar a requisição do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Usar real_escape_string para evitar SQL Injection (ou preparar statement)
    $usuarioId   = $conn->real_escape_string($_POST['usuario_id']);
    $viaturaId   = $conn->real_escape_string($_POST['viatura_id']);
    $rotaId      = $conn->real_escape_string($_POST['rota_id']);
    $dataViagem  = $conn->real_escape_string($_POST['data_viagem']);
    $horaInicio  = $conn->real_escape_string($_POST['hora_inicio']);
    $horaFim     = $conn->real_escape_string($_POST['hora_fim']);

    // Verificar se a viatura está disponível e associada ao motorista
    $sqlCheckDisponibilidade = "
        SELECT * 
        FROM viaturas 
        WHERE id = $viaturaId 
          AND motorista_id = $usuarioId 
          AND disponiveis = '1'
    ";
    $checkResult = $conn->query($sqlCheckDisponibilidade);
    
    if ($checkResult && $checkResult->num_rows > 0) {
        // Inserir os dados na tabela viagens
        $sqlInsert = "
            INSERT INTO viagens (usuario_id, viatura_id, rota_id, data_viagem, hora_inicio, hora_fim) 
            VALUES ($usuarioId, $viaturaId, $rotaId, '$dataViagem', '$horaInicio', '$horaFim')
        ";
        if ($conn->query($sqlInsert)) {
            echo "<div class='alert alert-success'>Viagem agendada com sucesso!</div>";
        } else {
            echo "<div class='alert alert-danger'>Erro ao agendar viagem: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Erro: O motorista e/ou a viatura selecionados não estão disponíveis ou não estão associados.</div>";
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
            <div class="form-group">
                <label for="motorista_id">Motorista</label>
                <select name="usuario_id" id="motorista_id" class="form-control" required>
                    <option value="">Selecione um motorista...</option>
                    <?php while ($row = $motoristasResult->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['motorista_id']); ?>">
                            <?= htmlspecialchars($row['motorista_nome']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="rota_id">Rota</label>
                <select name="rota_id" id="rota_id" class="form-control" required>
                    <option value="">Selecione uma rota...</option>
                    <?php 
                    // Cria um clone do resultado para não perder os dados para outro select
                    $rotasResultForSelect = $conn->query($sqlRotas);
                    while ($row = $rotasResultForSelect->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['rota_id']); ?>">
                            <?= htmlspecialchars($row['nome_rota']); ?>: <?= htmlspecialchars($row['ponto_partida']); ?> → <?= htmlspecialchars($row['ponto_destino']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="viatura_id">Veículo</label>
                <select name="viatura_id" id="viatura_id" class="form-control" required>
                    <option value="">Selecione um veículo...</option>
                    <?php 
                    // Clonar novamente o resultado para o select de viaturas
                    $rotasResultForViaturas = $conn->query($sqlRotas);
                    while ($row = $rotasResultForViaturas->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['viatura_id']); ?>">
                            <?= htmlspecialchars($row['matricula']); ?> - <?= htmlspecialchars($row['tipo_veiculo']); ?>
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
