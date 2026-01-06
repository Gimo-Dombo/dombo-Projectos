<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rota_id = $_POST['rota_id'];
    $hora_partida = $_POST['hora_partida'];
    $hora_chegada = $_POST['hora_chegada'];
    $paragens = json_decode($_POST['paragens'], true); // Paragens como array JSON

    // Inserir registro de viagem
    $query = "INSERT INTO viagens (rota_id, horario_partida, horario_chegada) VALUES ('$rota_id', '$hora_partida', '$hora_chegada')";
    if ($conn->query($query) === TRUE) {
        $viagem_id = $conn->insert_id;

        // Inserir paragens
        foreach ($paragens as $paragem) {
            $nome = $paragem['nome'];
            $hora_paragem = $paragem['hora_paragem'];
            $tempo_paragem = $paragem['tempo_paragem'];
            $embarques = $paragem['embarques'];
            $desembarques = $paragem['desembarques'];

            $query = "INSERT INTO paragens_viagem (viagem_id, nome, hora_paragem, tempo_paragem, embarques, desembarques) 
                      VALUES ('$viagem_id', '$nome', '$hora_paragem', '$tempo_paragem', '$embarques', '$desembarques')";
            $conn->query($query);
        }

        echo "Viagem registrada com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
