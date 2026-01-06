<?php
require_once 'database.php';

function criarRota($provincia, $cidade, $ponto_partida, $ponto_destino, $cor_faixa) {
    global $conn;
    $query = "INSERT INTO rotas (provincia, cidade, ponto_partida, ponto_destino, cor_faixa) VALUES ('$provincia', '$cidade', '$ponto_partida', '$ponto_destino', '$cor_faixa')";
    return $conn->query($query);
}

function obterRotas() {
    global $conn;
    $query = "SELECT * FROM rotas";
    return $conn->query($query);
}
?>
