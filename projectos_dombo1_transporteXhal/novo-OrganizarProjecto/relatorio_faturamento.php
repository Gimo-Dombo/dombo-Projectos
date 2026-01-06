<?php

include 'database.php';

$sql = "SELECT viatura_id, COUNT(*) AS total_passageiros, SUM(preco) AS faturamento
        FROM reserva
        WHERE status = 'confirmada'
        GROUP BY viatura_id";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "Viatura: " . $row['viatura_id'] . " - Passageiros: " . $row['total_passageiros'] . " - Faturamento: " . $row['faturamento'];
}

?>