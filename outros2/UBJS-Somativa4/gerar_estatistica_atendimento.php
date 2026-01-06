<?php
include('conectar.php');

$sql = "SELECT TipoServico, COUNT(*) AS Total
        FROM HistoricoAtendimentos
        GROUP BY TipoServico";

$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {
    while ($linha = $resultado->fetch_assoc()) {
        echo "Serviço: {$linha['TipoServico']}, Total: {$linha['Total']}<br>";
    }
} else {
    echo "Nenhum registro encontrado.";
}

$conn->close();
?>
