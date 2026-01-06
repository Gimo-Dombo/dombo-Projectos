<?php
include 'db.php';
session_start();

// Verificar se o usuário é passageiro
/* if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'passageiro') {
    header('Location: index1.php');
    exit();
}
*/

$message = '';

// Processar o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rota_id = filter_input(INPUT_POST, 'rota_id', FILTER_VALIDATE_INT);

    if ($rota_id) {
        $sql = "INSERT INTO viagens (usuario_id, rota_id) VALUES ({$_SESSION['user_id']}, $rota_id)";
        if ($mysqli->query($sql)) {
            $message = "Rota associada com sucesso!";
        } else {
            $message = "Erro ao associar rota: " . $mysqli->error;
        }
    } else {
        $message = "Por favor, selecione uma rota.";
    }
}

// Obter rotas disponíveis
$rotas_query = "SELECT id, ponto_partida, ponto_destino FROM rota";
$rotas_result = $mysqli->query($rotas_query);
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha de Rota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Escolher Rota</h1>

        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="rota_id" class="form-label">Selecione a Rota</label>
                <select name="rota_id" id="rota_id" class="form-select" required>
                    <option value="">Escolha uma rota</option>
                    <?php while ($rota = $rotas_result->fetch_assoc()): ?>
                        <option value="<?= $rota['id']; ?>">
                            <?= htmlspecialchars($rota['ponto_partida']) . " (Faixa: " . htmlspecialchars($rota['ponto_destino']) . ")"; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Escolher Rota</button>
        </form>
    </div>
</body>
</html>