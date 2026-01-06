<?php
include('conectar.php');

$sql = "SELECT C.Nome, C.Tipo, F.TipoServico, F.DataEntradaFila
        FROM FilasEspera F
        JOIN Clientes C ON F.Cliente_ID = C.ID
        ORDER BY C.Tipo, F.DataEntradaFila";

$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {
    while ($linha = $resultado->fetch_assoc()) {
        echo "Nome: {$linha['Nome']}, Tipo: {$linha['Tipo']}, Serviço: {$linha['TipoServico']}, Data: {$linha['DataEntradaFila']}<br>";
    }
} else {
    echo "Nenhum registro encontrado.";
}

$conn->close();
?>
