<?php

include('conectar.php');

$cliente_id = 1; // Exemplo de ID do cliente
$sql = "SELECT H.TipoServico, H.DataAtendimento
        FROM HistoricoAtendimentos H
        WHERE H.Cliente_ID = $cliente_id";
$resultado = $conn->query($sql);

while ($linha = $resultado->fetch_assoc()) {
    echo "Serviço: {$linha['TipoServico']}, Data: {$linha['DataAtendimento']}<br>";
}
?>