<?php
include('conexao.php');

$cliente_id = 1; // Exemplo de ID do cliente
$tipo_servico = "Atendimento";
$data_entrada = date("Y-m-d H:i:s");
$sql = "INSERT INTO Filas_de_Espera (Cliente_ID, Tipo_de_Serviço, Data_de_Entrada) VALUES ($cliente_id, '$tipo_servico', '$data_entrada')";

if ($conn->query($sql) === TRUE) {
    echo "Cliente adicionado à fila de espera com sucesso";
} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}
?>
