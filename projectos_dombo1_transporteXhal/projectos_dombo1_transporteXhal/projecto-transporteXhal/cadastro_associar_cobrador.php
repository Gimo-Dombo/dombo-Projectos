  <?php
include 'db.php';
//session_start();

// Verificar se o usuário é motorista
/* if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'motorista') {
   // header('Location: index1.php');
 //   exit();
}  */

$message = '';

// Processar o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $veiculo_id = filter_input(INPUT_POST, 'veiculo_id', FILTER_VALIDATE_INT);
    $cobrador_id = filter_input(INPUT_POST, 'cobrador_id', FILTER_VALIDATE_INT);

    if ($veiculo_id && $cobrador_id) {
        $sql = "UPDATE veiculos SET cobrador_id = $cobrador_id WHERE id = $veiculo_id AND motorista_id = {$_SESSION['user_id']}";
        if ($mysqli->query($sql)) {
            $message = "Cobrador associado com sucesso!";
        } else {
            $message = "Erro ao associar cobrador: " . $mysqli->error;
        }
    } else {
        $message = "Por favor, selecione um veículo e um cobrador.";
    }
}

// Obter veículos do motorista
$veiculos_query = "SELECT id, modelo FROM veiculos WHERE motorista_id";
//= {$_SESSION['user_id']}";
$veiculos_result = $mysqli->query($veiculos_query);

// Obter cobradores disponíveis
$cobradores_query = "SELECT id, nome FROM utilizadores WHERE tipo = 'cobrador'";
$cobradores_result = $mysqli->query($cobradores_query);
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
                <label for="cobrador_id" class="form-label">Selecione o Cobrador</label>
                <select name="cobrador_id" id="cobrador_id" class="form-select" required>
                    <option value="">Escolha um cobrador</option>
                    <?php while ($cobrador = $cobradores_result->fetch_assoc()): ?>
                        <option value="<?= $cobrador['id']; ?>"><?= htmlspecialchars($cobrador['nome']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Associar Cobrador</button>
        </form>
    </div>
</body>
</html>