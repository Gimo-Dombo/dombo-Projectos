<?php
include 'db.php';
session_start();
/* if ($_SESSION['categoria'] !== 'proprietario') {
    header('Location: index.php');
    exit();
}
    */

$proprietarioId = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $placa = mysqli_real_escape_string($mysqli, $_POST['placa']);
    $tipo = mysqli_real_escape_string($mysqli, $_POST['tipo']);
    $capacidade = (int)$_POST['capacidade'];

    $sql = "INSERT INTO veiculos (proprietario_id, placa, tipo, capacidade) VALUES ($proprietarioId, '$placa', '$tipo', $capacidade)";
    mysqli_query($mysqli, $sql);
}

$sql = "SELECT id, placa, tipo, capacidade FROM veiculos WHERE proprietario_id = $proprietarioId";
$result = mysqli_query($mysqli, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Veículos</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Meus Veículos</h1>
        <form action="" method="POST" class="mb-3">
            <input type="text" name="placa" class="form-control mb-2" placeholder="Placa do Veículo" required>
            <select name="tipo" class="form-select mb-2">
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
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['placa']; ?></td>
                    <td><?= $row['tipo']; ?></td>
                    <td><?= $row['capacidade']; ?></td>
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