<?php
include 'database.php'; 
session_start();

// Consulta para buscar motoristas disponíveis
$sqlMotoristas = "
    SELECT 
        id AS motorista_id, 
        nome AS motorista_nome
    FROM usuarios
    WHERE tipo_usuario = 'motorista'
";
$motoristasResult = $conn->query($sqlMotoristas);
if (!$motoristasResult) {
    die("Erro na consulta de motoristas: " . $conn->error);
}

// Consulta para buscar viaturas disponíveis
$sqlViaturas = "
    SELECT id, matricula, tipo_veiculo 
    FROM viaturas 
    WHERE disponiveis = '1'
";
$viaturasResult = $conn->query($sqlViaturas);
if (!$viaturasResult) {
    die("Erro na consulta de viaturas: " . $conn->error);
}

$mensagem = '';

// Processar o formulário (agendar viagem)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Usa real_escape_string para segurança
    $usuarioId   = $conn->real_escape_string($_POST['usuario_id']);
    $viaturaId   = $conn->real_escape_string($_POST['viatura_id']);
    $rotaId      = $conn->real_escape_string($_POST['rota_id']);
    $dataViagem  = $conn->real_escape_string($_POST['data_viagem']);
    $horaInicio  = $conn->real_escape_string($_POST['hora_inicio']);
    $horaFim     = $conn->real_escape_string($_POST['hora_fim']);

    // Validação: Verificar se a viatura está disponível e associada ao motorista
    $sqlCheckDisponibilidade = "
        SELECT * 
        FROM viaturas 
        WHERE id = $viaturaId 
          AND motorista_id = $usuarioId 
          AND disponiveis = '1'
    ";
    $checkResult = $conn->query($sqlCheckDisponibilidade);
    
    if ($checkResult && $checkResult->num_rows > 0) {
        $sqlInsert = "
            INSERT INTO viagens (usuario_id, viatura_id, rota_id, data_viagem, hora_inicio, hora_fim) 
            VALUES ($usuarioId, $viaturaId, $rotaId, '$dataViagem', '$horaInicio', '$horaFim')
        ";
        if ($conn->query($sqlInsert)) {
            $mensagem = "<div class='alert alert-success'>Viagem agendada com sucesso!</div>";
        } else {
            $mensagem = "<div class='alert alert-danger'>Erro ao agendar viagem: " . $conn->error . "</div>";
        }
    } else {
        $mensagem = "<div class='alert alert-danger'>Erro: O motorista e/ou a viatura selecionados não estão disponíveis ou não estão associados.</div>";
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
    <!-- Inclua o jQuery (via CDN, por exemplo) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h1>Agendar Viagem</h1>
        <?php if($mensagem) echo $mensagem; ?>
        <form action="" method="POST" id="formViagem">
            <!-- Motorista -->
            <div class="form-group">
                <label for="motorista_id">Motorista</label>
                <select name="usuario_id" id="motorista_id" class="form-control" required>
                    <option value="">Selecione um motorista...</option>
                    <?php while ($row = $motoristasResult->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['motorista_id'] ?? $row['id']); ?>">
                            <?= htmlspecialchars($row['motorista_nome'] ?? $row['nome']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <!-- Viatura -->
            <div class="form-group">
                <label for="viatura_id">Veículo</label>
                <select name="viatura_id" id="viatura_id" class="form-control" required>
                    <option value="">Selecione um veículo...</option>
                    <?php while ($row = $viaturasResult->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['id']); ?>">
                            <?= htmlspecialchars($row['matricula']); ?> - <?= htmlspecialchars($row['tipo_veiculo']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <!-- Dados associados (rota, motorista e cobrador) -->
            <div id="dadosAssociados" style="display:none; border:1px solid #ccc; padding:10px; margin-bottom:15px;">
                <h4>Dados Associados à Viatura</h4>
                <p><strong>Rota:</strong> <span id="nome_rota"></span> (<span id="ponto_partida"></span> → <span id="ponto_destino"></span>)</p>
                <p><strong>Motorista:</strong> <span id="motorista_nome"></span></p>
                <p><strong>Cobrador:</strong> <span id="cobrador_nome"></span></p>
            </div>
            <!-- Campo oculto para armazenar o id da rota -->
            <input type="hidden" name="rota_id" id="rota_id">
            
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
    
    <script>
        // Ao mudar o select de viatura, buscar os dados associados via AJAX
        $('#viatura_id').on('change', function(){
            var viaturaId = $(this).val();
            if(viaturaId){
                $.ajax({
                    url: 'get_dados_viatura2.php',
                    method: 'GET',
                    data: { viatura_id: viaturaId },
                    dataType: 'json',
                    success: function(data){
                        if(data){
                            // Atualiza os campos de exibição
                            $('#nome_rota').text(data.nome_rota || 'N/D');
                            $('#ponto_partida').text(data.ponto_partida || 'N/D');
                            $('#ponto_destino').text(data.ponto_destino || 'N/D');
                            $('#motorista_nome').text(data.motorista_nome || 'N/D');
                            $('#cobrador_nome').text(data.cobrador_nome || 'N/D');
                            // Preenche o campo oculto de rota
                            $('#rota_id').val(data.rota_id || '');
                            $('#dadosAssociados').show();
                        }
                    },
                    error: function(){
                        $('#dadosAssociados').hide();
                    }
                });
            } else {
                $('#dadosAssociados').hide();
            }
        });

        // Opcional: Caso queira que a seleção de motorista também acione a busca (se houver relação direta com a viatura),
        // você pode implementar lógica semelhante para o select #motorista_id.
    </script>
</body>
</html>
