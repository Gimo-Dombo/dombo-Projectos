<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_POST['usuario_id'];
    $rota_id = $_POST['rota_id'];

    $query = "INSERT INTO passageiros (usuario_id, rota_id) VALUES ('$usuario_id', '$rota_id')";

    if ($mysqli->query($query) === TRUE) {
        echo "Passageiro cadastrado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
