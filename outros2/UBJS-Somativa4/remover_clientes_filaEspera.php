<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remover Cliente da Fila</title>
</head>
<body>
    <h2>Remover Cliente da Fila de Espera</h2>
    <form method="POST" action="">
        <label for="fila_id">ID da Fila:</label>
        <input type="number" id="fila_id" name="fila_id" required><br><br>

        <button type="submit">Remover Cliente</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        include('conectar.php');

        $fila_id = $_POST['fila_id'];

        $sql = "DELETE FROM FilasEspera WHERE ID = $fila_id";

        if ($conn->query($sql) === TRUE) {
            echo "Cliente removido da fila de espera.";
        } else {
            echo "Erro: " . $conn->error;
        }

        $conn->close();
    }
    ?>
</body>
</html>