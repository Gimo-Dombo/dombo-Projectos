<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $data_nascimento = $_POST['data_nascimento'];
    $categoria_carta = $_POST['categoria_carta'];
    $bairro = $_POST['bairro'];
    $foto_perfil = $_POST['foto_perfil'];
    $terminal_partida = $_POST['terminal_partida'];
    $terminal_destino = $_POST['terminal_destino'];
    $viatura_id = $_POST['viatura_id'];

    $query = "INSERT INTO motoristas (nome, apelido, data_nascimento, categoria_carta, bairro, foto_perfil, terminal_partida, terminal_destino, viatura_id) VALUES ('$nome', '$apelido', '$data_nascimento', '$categoria_carta', '$bairro', '$foto_perfil', '$terminal_partida', '$terminal_destino', '$viatura_id')";

    if ($mysqli->query($query) === TRUE) {
        echo "Motorista cadastrado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
