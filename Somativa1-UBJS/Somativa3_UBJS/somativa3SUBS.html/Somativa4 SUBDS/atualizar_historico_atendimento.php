<?php

include('conexao.php');

$cliente_id = 1; // Exemplo de ID do cliente
$tipo_servico = "Atendimento";
$data_atendimento = date("Y-m-d H:i:s");
$sql = "INSERT INTO Historico_Atendimentos (Cliente_ID, Tipo_de_Serviço, Data_do_Atendimento) VALUES ($cliente_id, '$tipo_servico', '$data_atendimento')";

if ($conn->query($sql) === TRUE) {
    echo "Histórico de atendimento atualizado com sucesso";
} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}
?>
