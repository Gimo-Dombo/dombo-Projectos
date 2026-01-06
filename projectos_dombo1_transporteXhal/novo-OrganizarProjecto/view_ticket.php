<?php
include 'database.php';
session_start();
/*  if ($_SESSION['tipo_usuario'] !== 'passageiro') {
    header('Location: login22.php');
    exit();
}
*/


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rotaId = $_POST['rota_id'];
    $usuarioId = $_SESSION['usuario_id'];

    $sql = "INSERT INTO reservas (usuario_id, rota_id) VALUES ($usuarioId, $rotaId)";
    if (mysqli_query($conn, $sql)) {
        echo "Reserva feita com sucesso!";
    } else {
        echo "Erro ao reservar.";
    }
}

$sql = "SELECT id, nome_rota, ponto_partida, ponto_destino FROM rota";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo12991.css">
    <title>Comprar Bilhete</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Comprar Bilhete</h1>
        <form action="" method="POST">
            <select name="rota_id" class="form-select mb-3">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['nome_rota']; ?>  <?= $row['ponto_partida']; ?>  -   <?= $row['ponto_destino']; ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary">Reservar</button>
        </form>
    </div>
</body>
</html>