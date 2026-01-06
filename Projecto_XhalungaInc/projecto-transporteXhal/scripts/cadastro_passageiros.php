<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_POST['usuario_id'];
    $rota_id = $_POST['rota_id'];

    $query = "INSERT INTO passageiros (usuario_id, rota_id) VALUES ('$usuario_id', '$rota_id')";

    if ($conn->query($query) === TRUE) {
        echo "Passageiro cadastrado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
