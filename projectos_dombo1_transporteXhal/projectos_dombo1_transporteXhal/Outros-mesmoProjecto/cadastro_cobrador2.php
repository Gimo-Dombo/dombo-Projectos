<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $bairro = $_POST['bairro'];
    $foto_perfil = $_POST['foto_perfil'];
    $terminal_partida = $_POST['terminal_partida'];
    $terminal_destino = $_POST['terminal_destino'];
    $viatura_id = $_POST['viatura_id'];

    $query = "INSERT INTO cobradores (nome, apelido, bairro, foto_perfil, terminal_partida, terminal_destino, viatura_id) VALUES ('$nome', '$apelido', '$bairro', '$foto_perfil', '$terminal_partida', '$terminal_destino', '$viatura_id')";

    if ($mysqli->query($query) === TRUE) {
        echo "Cobrador cadastrado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
