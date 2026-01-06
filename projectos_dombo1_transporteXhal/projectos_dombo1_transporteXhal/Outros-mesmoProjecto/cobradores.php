<?php
require_once 'db.php';

function criarCobrador($nome, $apelido, $bairro, $foto_perfil, $terminal_partida, $terminal_destino, $viatura_id) {
    global $mysqli;
    $query = "INSERT INTO cobradores (nome, apelido, bairro, foto_perfil, terminal_partida, terminal_destino, viatura_id) VALUES ('$nome', '$apelido', '$bairro', '$foto_perfil', '$terminal_partida', '$terminal_destino', '$viatura_id')";
    return $mysqli->query($query);
}

function obterCobradores() {
    global $mysqli;
    $query = "SELECT * FROM cobradores";
    return $mysqli->query($query);
}
?>
