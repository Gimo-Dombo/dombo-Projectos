<?php
include 'db.php';
session_start();

// Verificar se o usuário é proprietário
/* if ($_SESSION['tipo'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}

// Verificar se o usuário está logado
if (!isset($_SESSION['utilizador_id'])) {
    header('Location: login22.php');
    exit();
}
    */

// Obter informações do veículo
$veiculo_id = $_GET['id'];
$sql = "SELECT * FROM viaturas WHERE id = $veiculo_id AND proprietario_id";  // = {$_SESSION['utilizador_id']}";
$result = mysqli_query($mysqli, $sql);
$veiculo = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $placa = $_POST['matricula'];
    $tipo = $_POST['tipo_veiculo'];
    $capacidade = $_POST['capacidade'];

    $sql = "UPDATE viaturas SET matricula = '$placa', tipo_veiculo = '$tipo', capacidade = '$capacidade' WHERE id = $veiculo_id AND proprietario_id"; // = {$_SESSION['utilizador_id']}";

    if (mysqli_query($mysqli, $sql)) {
        header('Location: proprietario_dashboard.php');
        exit();
    } else {
        $error = "Erro ao atualizar veículo: " . mysqli_error($mysqli);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Veículo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Editar Veículo</h1>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="matricula" class="form-label">Placa</label>
                <input type="text" name="matricula" id="matricula" class="form-control" value="<?= htmlspecialchars($veiculo['matricula']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo</label>
                <input type="text" name="tipo_veiculo" id="tipo_veiculo" class="form-control" value="<?= htmlspecialchars($veiculo['tipo_veiculo']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="capacidade" class="form-label">Capacidade</label>
                <input type="number" name="capacidade" id="capacidade" class="form-control" value="<?= htmlspecialchars($veiculo['capacidade']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
