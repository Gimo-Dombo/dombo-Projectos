<?php
require_once 'database.php';

function criarCobrador($nome, $apelido, $bairro, $foto_perfil, $terminal_partida, $terminal_destino, $viatura_id) {
    global $conn;
    $query = "INSERT INTO cobradores (nome, apelido, bairro, foto_perfil, terminal_partida, terminal_destino, viatura_id) VALUES ('$nome', '$apelido', '$bairro', '$foto_perfil', '$terminal_partida', '$terminal_destino', '$viatura_id')";
    return $conn->query($query);
}

function obterCobradores() {
    global $conn;
    $query = "SELECT * FROM cobradores";
    return $conn->query($query);
}
?>
