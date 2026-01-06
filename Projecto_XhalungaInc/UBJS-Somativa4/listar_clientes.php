<?php

include('conectar.php');

$conn = conectarBanco();
$sql = "SELECT C.Nome, C.Tipo, F.TipoServico, F.DataEntradaFila
        FROM FilasEspera F
        JOIN Clientes C ON F.Cliente_ID = C.ID
        ORDER BY C.Tipo, F.DataEntradaFila";
$resultado = $conn->query($sql);

while ($linha = $resultado->fetch_assoc()) {
    echo "Nome: {$linha['Nome']}, Tipo: {$linha['Tipo']}, Serviço: {$linha['TipoServico']}, Data: {$linha['DataEntradaFila']}<br>";
}
?>