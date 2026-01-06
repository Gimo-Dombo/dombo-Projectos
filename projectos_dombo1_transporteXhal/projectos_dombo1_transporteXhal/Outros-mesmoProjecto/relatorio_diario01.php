<?php
session_start();
include('db.php');

// Verificar se o usuário é proprietário
if ($_SESSION['tipo'] !== 'proprietario') {
    header('Location: login.php');
    exit();
}

// Consultar relatórios de viagens do proprietário
$id_proprietario = $_SESSION['user_id'];
$sql_relatorio = "SELECT v.modelo AS modelo_viatura, m.nome AS nome_motorista, COUNT(h.id) AS numero_viagens
                  FROM historico_viagens h
                  JOIN veiculos v ON h.id_viatura = v.id
                  JOIN usuarios m ON h.id_motorista = m.id
                  WHERE v.id_proprietario = '$id_proprietario' AND DATE(h.data_viagem) = CURDATE()
                  GROUP BY v.id, m.id";
$result = $mysqli->query($sql_relatorio);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Diário</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h2>Relatório Diário de Viagens</h2>
        <div class="relatorio">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="relatorio-item">
                    <p><strong>Viatura:</strong> <?php echo $row['modelo_viatura']; ?></p>
                    <p><strong>Motorista:</strong> <?php echo $row['nome_motorista']; ?></p>
                    <p><strong>Número de Viagens Hoje:</strong> <?php echo $row['numero_viagens']; ?></p>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>