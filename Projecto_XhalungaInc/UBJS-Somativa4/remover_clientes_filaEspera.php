<?php

include('conectar.php');

$fila_id = 1; // ID da entrada na fila
$sql = "DELETE FROM FilasEspera WHERE ID = $fila_id";
if ($conn->query($sql)) {
    echo "Cliente removido da fila de espera.";
}
?>