<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cidade = $_POST['cidade'];
    $partida = $_POST['partida'];
    $destino = $_POST['destino'];
    $provincia = $_POST['provincia'];
    $cor_faixa = $_POST['cor_faixa'];
    $nome_rota = $_POST['nome_rota'];

    $query = "INSERT INTO rotas (cidade, partida, destino, provincia, cor_faixa, nome_rota) VALUES ('$cidade', '$partida', '$destino', '$provincia', '$cor_faixa', '$nome_rota')";

    if ($mysqli->query($query) === TRUE) {
        echo "Rota adicionada com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }

    $mysqli->close();
}
?>
