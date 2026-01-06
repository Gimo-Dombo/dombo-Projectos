<?php

include('conectar.php');

$nome = 'João Silva';
$tipo = 'Regular';
$sql = "INSERT INTO Clientes (Nome, Tipo) VALUES ('$nome', '$tipo')";
if ($conn->query($sql)) {
    echo "Cliente inserido com sucesso.";
}
?>