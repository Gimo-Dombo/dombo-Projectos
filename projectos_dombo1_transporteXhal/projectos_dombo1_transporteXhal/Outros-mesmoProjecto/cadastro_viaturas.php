<?php
include 'db.php';
session_start();

/* if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'proprietario') {
    header('Location: index1.php');
    exit();
}
*/

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Coletar e sanitizar os dados
    $placa = filter_input(INPUT_POST, 'placa', FILTER_SANITIZE_STRING);
    $modelo = filter_input(INPUT_POST, 'modelo', FILTER_SANITIZE_STRING);
    $cor = filter_input(INPUT_POST, 'cor', FILTER_SANITIZE_STRING);
    $motorista_id = filter_input(INPUT_POST, 'motorista_id', FILTER_VALIDATE_INT);
    $cobrador_id = filter_input(INPUT_POST, 'cobrador_id', FILTER_VALIDATE_INT);
    $rota_id = filter_input(INPUT_POST, 'rota_id', FILTER_VALIDATE_INT);

    if ($placa && $modelo && $cor && $motorista_id && $rota_id) {
        // Gera uma identificação única para o veículo
        $identificacao_unica = strtoupper(substr(md5($placa . time()), 0, 8));

        // Obter a cor da faixa da rota
        $rota_query = "SELECT cor_faixa FROM rotas WHERE id = $rota_id";
        $rota_result = $mysqli->query($rota_query);
        if ($rota_result->num_rows > 0) {
            $rota = $rota_result->fetch_assoc();
            $faixa_cor = $rota['cor_faixa'];

            // Inserir o veículo no banco
            $sql = "INSERT INTO veiculos (placa, modelo, cor, proprietario_id, motorista_id, cobrador_id, identificacao_unica) 
                    VALUES ('$placa', '$modelo', '$faixa_cor', {$_SESSION['user_id']}, $motorista_id, $cobrador_id, '$identificacao_unica')";

            if ($mysqli->query($sql)) {
                $message = "Veículo cadastrado com sucesso! Identificação: $identificacao_unica";
            } else {
                $message = "Erro ao cadastrar veículo: " . $mysqli->error;
            }
        } else {
            $message = "Rota inválida.";
        }
    } else {
        $message = "Por favor, preencha todos os campos obrigatórios.";
    }
}

// Obter motoristas e cobradores
$motoristas_query = "SELECT id, nome FROM usuarios WHERE tipo = 'motorista'";
$motoristas_result = $mysqli->query($motoristas_query);

$cobradores_query = "SELECT id, nome FROM usuarios WHERE tipo = 'cobrador'";
$cobradores_result = $mysqli->query($cobradores_query);

$rotas_query = "SELECT id, nome_rota FROM rotas";
$rotas_result = $mysqli->query($rotas_query);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Veículo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Cadastro de Veículo</h1>

        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="placa" class="form-label">Placa</label>
                <input type="text" name="placa" id="placa" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="modelo" class="form-label">Modelo</label>
                <input type="text" name="modelo" id="modelo" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="cor" class="form-label">Cor do Veículo</label>
                <input type="text" name="cor" id="cor" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="motorista_id" class="form-label">Motorista</label>
                <select name="motorista_id" id="motorista_id" class="form-select" required>
                    <?php while ($row = $motoristas_result->fetch_assoc()): ?>
                        <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['nome']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="cobrador_id" class="form-label">Cobrador</label>
                <select name="cobrador_id" id="cobrador_id" class="form-select">
                    <option value="">Nenhum</option>
                    <?php while ($row = $cobradores_result->fetch_assoc()): ?>
                        <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['nome']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="rota_id" class="form-label">Rota</label>
                <select name="rota_id" id="rota_id" class="form-select" required>
                    <?php while ($row = $rotas_result->fetch_assoc()): ?>
                        <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['nome']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Cadastrar Veículo</button>
        </form>
    </div>
</body>
</html>