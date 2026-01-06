<?php
include 'db.php';
//session_start();

// Verificar se o usuário é proprietario
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'proprietario') {
    header('Location: login22.php');
   exit();
}  

$message = '';

// Processar o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $veiculo_id = filter_input(INPUT_POST, 'veiculo_id', FILTER_VALIDATE_INT);
    $motorista_id = filter_input(INPUT_POST, 'motorista_id', FILTER_VALIDATE_INT);

    if ($veiculo_id && $motorista_id) {
        $sql = "UPDATE veiculos SET motorista_id = $motorista_id WHERE id = $veiculo_id AND cobrador_id = {$_SESSION['user_id']}";
        if ($mysqli->query($sql)) {
            $message = "Motorista associado com sucesso!";
        } else {
            $message = "Erro ao associar Motorista: " . $mysqli->error;
        }
    } else {
        $message = "Por favor, selecione um veículo e um Motorista.";
    }
}

// Obter veículos do motorista
$veiculos_query = "SELECT id, modelo FROM veiculos WHERE motorista_id";
//= {$_SESSION['user_id']}";
$veiculos_result = $mysqli->query($veiculos_query);

// Obter cobradores disponíveis
$motoristas_query = "SELECT id, nome FROM utilizadores WHERE tipo = 'motorista'";
$motoristas_result = $mysqli->query($motoristas_query);
?>

    <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Associação de Cobrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Associar Cobrador</h1>

        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="veiculo_id" class="form-label">Selecione o Veículo</label>
                <select name="veiculo_id" id="veiculo_id" class="form-select" required>
                    <option value="">Escolha um veículo</option>
                    <?php while ($veiculo = $veiculos_result->fetch_assoc()): ?>
                        <option value="<?= $veiculo['id']; ?>"><?= htmlspecialchars($veiculo['modelo']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="motorista_id" class="form-label">Selecione o Cobrador</label>
                <select name="motorista_id" id="motorista_id" class="form-select" required>
                    <option value="">Escolha um Motorista </option>
                    <?php while ($motorista = $motoristas_result->fetch_assoc()): ?>
                        <option value="<?= $motorista['id']; ?>"><?= htmlspecialchars($motorista['nome']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Associar Cobrador</button>
        </form>
    </div>
</body>
</html>