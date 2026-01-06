<?php
include('db.php');

// Consulta as viaturas cadastradas
$sql = "SELECT * FROM veiculos";
$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viaturas Disponíveis</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Viaturas Disponíveis</h2>
        <ul>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <li><?php echo $row['modelo'] . " - " . $row['placa'] . " - " . $row['tipo_veiculo']; ?></li>
            <?php } ?>
        </ul>
    </div>
</body>
</html>