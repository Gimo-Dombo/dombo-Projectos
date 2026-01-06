<?php

include('conectar.php');

$sql = "SELECT TipoServico, COUNT(*) AS Total
        FROM HistoricoAtendimentos
        GROUP BY TipoServico";
$resultado = $conn->query($sql);

while ($linha = $resultado->fetch_assoc()) {
    echo "Serviço: {$linha['TipoServico']}, Total: {$linha['Total']}<br>";
}
?>