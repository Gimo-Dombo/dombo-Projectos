<?php
include 'database.php';
session_start();

// Verifica se o usuário é proprietário e está logado
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}

// Verifica se o ID do veículo foi passado
if (isset($_GET['id'])) {
    $veiculo_id = $_GET['id'];

    // Busca os dados do veículo
    $sql = "SELECT * FROM viaturas WHERE id = '$veiculo_id'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 1) {
        $veiculo = mysqli_fetch_assoc($result);
    } else {
        die("Veículo não encontrado!");
    }

    // Atualiza os dados do veículo
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $matricula = mysqli_real_escape_string($conn, $_POST['matricula']);
        $tipo_veiculo = mysqli_real_escape_string($conn, $_POST['tipo_veiculo']);
        $capacidade = mysqli_real_escape_string($conn, $_POST['capacidade']);

        $updateQuery = "UPDATE viaturas SET matricula='$matricula', tipo_veiculo='$tipo_veiculo', capacidade='$capacidade' WHERE id='$veiculo_id'";

        if (mysqli_query($conn, $updateQuery)) {
            echo "Veículo atualizado com sucesso!";
            header('Location: proprietario_dashboardExp.php');
            exit();
        } else {
            echo "Erro ao atualizar veículo: " . mysqli_error($conn);
        }
    }
} else {
    die("ID do veículo não especificado!");
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Veículo</title>
    <link rel="stylesheet" href="estilo12990.css">
</head>
<body>
    <div class="container">
        <h1>Editar Veículo</h1>
        <form method="POST">
            <label for="matricula">Matrícula:</label>
            <input type="text" name="matricula" id="matricula" value="<?= htmlspecialchars($veiculo['matricula']) ?>" required>

            <label for="tipo_veiculo">Tipo de Veículo:</label>
            <input type="text" name="tipo_veiculo" id="tipo_veiculo" value="<?= htmlspecialchars($veiculo['tipo_veiculo']) ?>" required>

            <label for="capacidade">Capacidade:</label>
            <input type="number" name="capacidade" id="capacidade" value="<?= htmlspecialchars($veiculo['capacidade']) ?>" required>

            <button type="submit" class="btn btn-editar">Atualizar Veículo</button>
        </form>
    </div>
</body>
</html>
