<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cobrador_id = $_POST['cobrador_id'];
    $viatura_id = $_POST['viatura_id'];

    $query = "INSERT INTO associacoes_cobradores (cobrador_id, viatura_id) VALUES ('$cobrador_id', '$viatura_id')";

    if ($conn->query($query) === TRUE) {
        echo "Cobrador associado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
