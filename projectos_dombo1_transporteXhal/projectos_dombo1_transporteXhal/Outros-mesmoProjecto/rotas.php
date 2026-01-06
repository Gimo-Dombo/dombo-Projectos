<?php
require_once 'db.php';

function criarRota($provincia, $cidade, $ponto_partida, $ponto_destino, $cor_faixa) {
    global $mysqli;
    $query = "INSERT INTO rotas (provincia, cidade, ponto_partida, ponto_destino, cor_faixa) VALUES ('$provincia', '$cidade', '$ponto_partida', '$ponto_destino', '$cor_faixa')";
    return $mysqli->query($query);
}

function obterRotas() {
    global $mysqli;
    $query = "SELECT * FROM rotas";
    return $mysqli->query($query);
}
?>
