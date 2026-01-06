<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $partida = $_POST['ponto_partida'];
    $destino = $_POST['ponto_destino'];
    $paragens = $_POST['paragens']; // Paragens separadas por vírgula

    $query = "INSERT INTO rota (ponto_partida, ponto_destino) VALUES ('$partida', '$destino')";
    if ($conn->query($query) === TRUE) {
        $rota_id = $conn->insert_id;

        $paragens_array = explode(',', $paragens);
        foreach ($paragens_array as $index => $paragem) {
            $query = "INSERT INTO paragens (rota_id, nome_paragem, ordem) VALUES ('$rota_id', '$paragem', '$index')";
            $conn->query($query);
        }

        echo "Rota e paragens cadastradas com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
