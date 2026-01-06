<?php
include 'database.php'; // Certifique-se de que este arquivo contém a conexão com $conn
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
    WHERE viaturas.disponiveis = 1
";
$rotasResult = mysqli_query($conn, $sqlRotas);

// Buscar motoristas disponíveis
$sqlMotoristas = "
    SELECT 
        usuarios.id AS motorista_id, 
        usuarios.nome AS motorista_nome
    FROM usuarios
    WHERE usuarios.tipo_usuario = 'motorista'
";
$motoristasResult = mysqli_query($conn, $sqlMotoristas);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitizar os dados recebidos
    $usuarioId = mysqli_real_escape_string($conn, $_POST['usuario_id']);
    $viaturaId = mysqli_real_escape_string($conn, $_POST['viatura_id']);
    $rotaId = mysqli_real_escape_string($conn, $_POST['rota_id']);
    $dataViagem = mysqli_real_escape_string($conn, $_POST['data_viagem']);
    $horaInicio = mysqli_real_escape_string($conn, $_POST['hora_inicio']);
    $horaFim = mysqli_real_escape_string($conn, $_POST['hora_fim']);

    // Validar se o motorista e a viatura estão associados e disponíveis
    $sqlValidar = "
        SELECT * 
        FROM viaturas 
        WHERE id = '$viaturaId' AND motorista_id = '$usuarioId' AND disponivel = 1
    ";
    $validarResult = mysqli_query($conn, $sqlValidar);

    if (mysqli_num_rows($validarResult) > 0) {
        // Inserir os dados na tabela viagens
        $sql = "
            INSERT INTO viagens (usuario_id, viatura_id, rota_id, data_viagem, hora_inicio, hora_fim) 
            VALUES ('$usuarioId', '$viaturaId', '$rotaId', '$dataViagem', '$horaInicio', '$horaFim')
        ";
        
        if (mysqli_query($conn, $sql)) {
            echo "Viagem agendada com sucesso!";
        } else {
            echo "Erro ao agendar viagem: " . mysqli_error($conn);
        }
    } else {
        echo "Erro: O motorista e a viatura selecionados não estão disponíveis ou não estão associados.";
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
                    <?php while ($row = mysqli_fetch_assoc($motoristasResult)): ?>
                        <option value="<?= $row['motorista_id']; ?>"><?= $row['motorista_nome']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="rota_id">Rota</label>
                <select name="rota_id" id="rota_id" class="form-control" required>
                    <option value="">Selecione uma rota...</option>
                    <?php while ($row = mysqli_fetch_assoc($rotasResult)): ?>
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
                    mysqli_data_seek($rotasResult, 0); 
                    while ($row = mysqli_fetch_assoc($rotasResult)): ?>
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
