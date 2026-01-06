<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $viagem_id = $_POST['viagem_id'];
    $paragem = $_POST['paragem'];
    $hora_paragem = $_POST['hora_paragem'];
    $tempo_paragem = $_POST['tempo_paragem'];
    $embarques = $_POST['embarques'];
    $desembarques = $_POST['desembarques'];

    $query = "INSERT INTO paragens_viagem (viagem_id, nome, hora_paragem, tempo_paragem, embarques, desembarques) 
              VALUES ('$viagem_id', '$paragem', '$hora_paragem', '$tempo_paragem', '$embarques', '$desembarques')";

    if ($conn->query($query) === TRUE) {
        echo "Paragem registrada com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
