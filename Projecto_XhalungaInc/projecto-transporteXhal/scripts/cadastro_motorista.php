<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_POST['usuario_id'];
    $viatura_id = $_POST['viatura_id'];

    $query = "INSERT INTO motoristas (usuario_id, viatura_id) VALUES ('$usuario_id', '$viatura_id')";

    if ($conn->query($query) === TRUE) {
        echo "Motorista cadastrado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();

?>
