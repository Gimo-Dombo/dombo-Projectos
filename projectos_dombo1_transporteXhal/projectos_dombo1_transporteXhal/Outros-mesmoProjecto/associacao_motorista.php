<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $motorista_id = $_POST['motorista_id'];
    $viatura_id = $_POST['viatura_id'];

    $query = "INSERT INTO associacoes_motoristas (motorista_id, viatura_id) VALUES ('$motorista_id', '$viatura_id')";

    if ($mysqli->query($query) === TRUE) {
        echo "Motorista associado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
