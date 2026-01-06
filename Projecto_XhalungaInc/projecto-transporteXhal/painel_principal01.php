<?php
include('db.php');

// Consulta as viaturas disponíveis
$sql = "SELECT * FROM veiculos";
$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Principal</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h2>Painel Principal</h2>
        <h3>Viaturas Disponíveis:</h3>
        <ul>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <li><?php echo $row['modelo'] . " - " . $row['placa']; ?></li>
            <?php } ?>
        </ul>
    </div>
</body>
</html>