<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rota_id = $_POST['rota_id'];
    $partida = $_POST['partida'];
    $destino = $_POST['destino'];
    $paragens = $_POST['paragens']; // Paragens separadas por vírgula

    // Atualizar rota
    $query = "UPDATE rotas SET partida = '$partida', destino = '$destino' WHERE id = '$rota_id'";
    if ($mysqli->query($query) === TRUE) {
        // Deletar paragens antigas
        $query = "DELETE FROM paragens WHERE rota_id = '$rota_id'";
        $mysqli->query($query);

        // Inserir novas paragens
        $paragens_array = explode(',', $paragens);
        foreach ($paragens_array as $index => $paragem) {
            $query = "INSERT INTO paragens (rota_id, nome, ordem) VALUES ('$rota_id', '$paragem', '$index')";
            $mysqli->query($query);
        }

        echo "Rota e paragens atualizadas com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
