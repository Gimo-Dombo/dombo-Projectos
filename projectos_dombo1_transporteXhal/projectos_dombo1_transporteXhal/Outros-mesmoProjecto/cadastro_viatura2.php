<?php
include 'db.php';
session_start();

// Obter veículos do proprietário ou rotas
$veiculos_query = "SELECT id, modelo, tipo_veiculo FROM veiculos WHERE proprietario_id "; //= {$_SESSION['user_id']}";

$veiculos_result = $mysqli->query($veiculos_query);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Processar a seleção do veículo
    $veiculo_id = filter_input(INPUT_POST, 'veiculo_id', FILTER_VALIDATE_INT);
    $rota_id = filter_input(INPUT_POST, 'rota_id', FILTER_VALIDATE_INT);

    if ($veiculo_id && $rota_id) {
        // Associe o veículo à rota
        $sql = "UPDATE veiculos SET rota_id = $rota_id WHERE id = $veiculo_id";
        if ($mysqli->query($sql)) {
            $message = "Veículo associado à rota com sucesso!";
        } else {
            $message = "Erro ao associar veículo: " . $mysqli->error;
        }
    } else {
        $message = "Por favor, selecione um veículo e uma rota.";
    }
}

// Obter rotas disponíveis
$rotas_query = "SELECT id, nome_rota FROM rotas";
$rotas_result = $mysqli->query($rotas_query);



function getLotacaoMaxima($tipo_veiculo) {
    switch ($tipo_veiculo) {
        case 'Mini-Bus':
            return 24;
        case 'Coaster':
            return 38;
        case 'Machibombo-A':
            return 60;
        case 'Machibombo-B':
            return 80;
        case 'Comboio':
            return '> 80';
        case 'Carro Particular':
            return 12;
        case 'Táxi':
            return '>= 4';
        case 'Txopela':
            return '< 4';
        default:
            return 'Desconhecido';
    }
}



?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha de Veículo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function updateLotacao() {
            const tipo = document.querySelector('#veiculo_id option:checked').dataset.tipo;
            const lotacao = document.getElementById('lotacao');
            if (tipo) {
                const lotacaoMaxima = {
                    'Mini-Bus': '24 passageiros',
                    'Coaster': '38 passageiros',
                    'Machibombo-A': '60 passageiros',
                    'Machibombo-B': '80 passageiros',
                    'Comboio': 'Mais de 80 passageiros',
                    'Carro Particular': '12 passageiros',
                    'Táxi': 'Pelo menos 4 passageiros',
                    'Txopela': 'Menos de 4 passageiros'
                };
                lotacao.textContent = `Capacidade máxima: ${lotacaoMaxima[tipo] || 'Desconhecida'}`;
            }
        }
    </script>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Escolha de Veículo</h1>

        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form action="cadastro_viatura2.php" method="POST">
            <div class="mb-3">
                <label for="veiculo_id" class="form-label">Selecione o Veículo</label>
                <select name="veiculo_id" id="veiculo_id" class="form-select" onchange="updateLotacao()" required>
                    <option value="">Escolha um veículo</option>
                    <?php while ($veiculo = $veiculos_result->fetch_assoc()): ?>
                        <option value="<?= $veiculo['id']; ?>" data-tipo="<?= $veiculo['tipo_veiculo']; ?>">
                            <?= htmlspecialchars($veiculo['modelo']) . " - " . htmlspecialchars($veiculo['tipo_veiculo']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <p id="lotacao" class="mb-3"></p>

            <div class="mb-3">
                <label for="rota_id" class="form-label">Selecione a Rota</label>
                <select name="rota_id" id="rota_id" class="form-select" required>
                    <option value="">Escolha uma rota</option>
                    <?php while ($rota = $rotas_result->fetch_assoc()): ?>
                        <option value="<?= $rota['id']; ?>"><?= htmlspecialchars($rota['nome']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Associar Veículo</button>
        </form>
    </div>
</body>
</html>