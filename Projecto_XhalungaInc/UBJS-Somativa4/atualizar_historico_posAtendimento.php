<?php

include('conectar.php');

$cliente_id = 1; // ID do cliente
$tipo_servico = 'Atendimento';
$data_atendimento = date('Y-m-d H:i:s');
$sql = "INSERT INTO HistoricoAtendimentos (Cliente_ID, TipoServico, DataAtendimento) 
        VALUES ($cliente_id, '$tipo_servico', '$data_atendimento')";
if ($conn->query($sql)) {
    echo "Histórico de atendimentos atualizado.";
}
?>