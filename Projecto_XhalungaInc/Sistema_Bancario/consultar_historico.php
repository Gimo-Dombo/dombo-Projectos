<?php

$cliente_id = 1; // Substituir pelo ID do cliente desejado
$query = "SELECT h.Tipo_Servico, h.Data_Atendimento 
          FROM Historico_Atendimentos h
          WHERE h.Cliente_ID = $cliente_id";
$resultado = $mysqli->query($query);

?>