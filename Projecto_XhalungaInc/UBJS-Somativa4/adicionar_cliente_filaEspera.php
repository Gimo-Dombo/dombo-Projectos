<?php

include('conectar.php');

$cliente_id = 1; // ID do cliente
$tipo_servico = 'Atendimento';
$data_entrada = date('Y-m-d H:i:s');
$sql = "INSERT INTO FilasEspera (Cliente_ID, TipoServico, DataEntradaFila) 
        VALUES ($cliente_id, '$tipo_servico', '$data_entrada')";
if ($conn->query($sql)) {
    echo "Cliente adicionado à fila de espera.";
}
?>