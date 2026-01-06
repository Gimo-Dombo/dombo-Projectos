<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $proprietario_id = $_POST['proprietario_id'];
    $motorista_id = $_POST['motorista_id'];
    $viatura_id = $_POST['viatura_id'];

    $query = "INSERT INTO notificacoes (proprietario_id, motorista_id, viatura_id, tipo) VALUES ('$proprietario_id', '$motorista_id', '$viatura_id', 'associacao_motorista')";

    if ($mysqli->query($query) === TRUE) {
        echo "Notificação enviada com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
