<?php
require_once 'db.php';

function criarMotorista($nome, $apelido, $data_nascimento, $categoria_carta, $bairro, $foto_perfil, $terminal_partida, $terminal_destino, $viatura_id) {
    global $mysqli;
    $query = "INSERT INTO motoristas (nome, apelido, data_nascimento, categoria_carta, bairro, foto_perfil, terminal_partida, terminal_destino, viatura_id) VALUES ('$nome', '$apelido', '$data_nascimento', '$categoria_carta', '$bairro', '$foto_perfil', '$terminal_partida', '$terminal_destino', '$viatura_id')";
    return $mysqli->query($query);
}

function obterMotoristas() {
    global $mysqli;
    $query = "SELECT * FROM motoristas";
    return $mysqli->query($query);
}
?>
