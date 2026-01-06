<?php
include('conexao.php');

$nome = "João Silva";
$tipo = "Regular";
$sql = "INSERT INTO Clientes (Nome, Tipo) VALUES ('$nome', '$tipo')";

if ($conn->query($sql) === TRUE) {
    echo "Novo cliente inserido com sucesso";
} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}
?>
