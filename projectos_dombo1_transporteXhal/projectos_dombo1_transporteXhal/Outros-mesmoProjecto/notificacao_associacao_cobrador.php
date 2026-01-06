<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $motorista_id = $_POST['motorista_id'];
    $cobrador_id = $_POST['cobrador_id'];
    $viatura_id = $_POST['viatura_id'];

    $query = "INSERT INTO notificacoes (motorista_id, cobrador_id, viatura_id, tipo) VALUES ('$motorista_id', '$cobrador_id', '$viatura_id', 'associacao_cobrador')";

    if ($mysqli->query($query) === TRUE) {
        echo "Notificação enviada com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
