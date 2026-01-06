<?php
require_once 'database.php';

function criarMotorista($nome, $apelido, $data_nascimento, $categoria_carta, $bairro, $foto_perfil, $terminal_partida, $terminal_destino, $viatura_id) {
    global $conn;
    $query = "INSERT INTO motoristas (nome, apelido, data_nascimento, categoria_carta, bairro, foto_perfil, terminal_partida, terminal_destino, viatura_id) VALUES ('$nome', '$apelido', '$data_nascimento', '$categoria_carta', '$bairro', '$foto_perfil', '$terminal_partida', '$terminal_destino', '$viatura_id')";
    return $conn->query($query);
}

function obterMotoristas() {
    global $conn;
    $query = "SELECT * FROM motoristas";
    return $conn->query($query);
}
?>
