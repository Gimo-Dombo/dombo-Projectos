<?php
include('conexao.php');

$cliente_id = 1; // Exemplo de ID do cliente
$sql = "DELETE FROM Filas_de_Espera WHERE Cliente_ID = $cliente_id";

if ($conn->query($sql) === TRUE) {
    echo "Cliente removido da fila de espera com sucesso";
} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}
?>
