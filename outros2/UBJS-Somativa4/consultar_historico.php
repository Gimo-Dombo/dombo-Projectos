<?php
include('conectar.php');

$cliente_id = 1; // Exemplo de ID do cliente

$sql = "SELECT TipoServico, DataAtendimento
        FROM HistoricoAtendimentos
        WHERE Cliente_ID = $cliente_id";

$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {
    while ($linha = $resultado->fetch_assoc()) {
        echo "Serviço: {$linha['TipoServico']}, Data: {$linha['DataAtendimento']}<br>";
    }
} else {
    echo "Nenhum registro encontrado.";
}

$conn->close();
?>
