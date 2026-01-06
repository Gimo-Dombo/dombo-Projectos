<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $acao = $_POST['acao'];
    $partida = $_POST['partida'];
    $destino = $_POST['destino'];
    $rota_id = $_POST['rota_id'] ?? null;

    if ($acao == 'adicionar') {
        $query = "INSERT INTO rotas (partida, destino) VALUES ('$partida', '$destino')";
    } elseif ($acao == 'editar') {
        $query = "UPDATE rotas SET partida = '$partida', destino = '$destino' WHERE id = '$rota_id'";
    } elseif ($acao == 'deletar') {
        $query = "DELETE FROM rotas WHERE id = '$rota_id'";
    }

    if ($conn->query($query) === TRUE) {
        echo "Ação realizada com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
