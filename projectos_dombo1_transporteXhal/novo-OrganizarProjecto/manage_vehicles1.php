<?php
include 'database.php';
session_start();

if ($_SESSION['tipo_usuario'] !== 'proprietario' || 'admin') {
    header('Location: login22.php');
    exit();
}

$proprietarioId = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $placa = mysqli_real_escape_string($conn, $_POST['matricula']);
    $tipo = mysqli_real_escape_string($conn, $_POST['tipo_veiculo']);
    $capacidade = (int)$_POST['capacidade'];

    $sql = "INSERT INTO viaturas (matricula, tipo_veiculo, capacidade, proprietario_id) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssii", $placa, $tipo, $capacidade, $proprietarioId);
    $stmt->execute();
}

$sql = "SELECT id, matricula, tipo_veiculo, capacidade FROM viaturas WHERE proprietario_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $proprietarioId);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Veículos</title>
    <link rel="stylesheet" href="estilo126.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Meus Veículos</h1>
        <form action="" method="POST" class="mb-3">
            <input type="text" name="matricula" class="form-control mb-2" placeholder="Matricula do Veículo" required>
            <select name="tipo_veiculo" class="form-select mb-2">
                <option value="Mini Bus">Mini Bus</option>
                <option value="Coaster">Coaster</option>
                <option value="Machibombo">Machibombo</option>
                <option value="Carro Particular">Carro Particular</option>
            </select>
            <input type="number" name="capacidade" class="form-control mb-2" placeholder="Capacidade" required>
            <button type="submit" class="btn btn-primary">Adicionar Veículo</button>
        </form>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Tipo</th>
                    <th>Capacidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['matricula']); ?></td>
                    <td><?= htmlspecialchars($row['tipo_veiculo']); ?></td>
                    <td><?= htmlspecialchars($row['capacidade']); ?></td>
                    <td>
                        <a href="delete_vehicle.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Excluir</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>