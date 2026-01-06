<?php
include 'php/conexao.php';
session_start();

// Verificar se o usuário é gerente
include 'acesso.php';
verificar_acesso(['gerente']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome_mesa = $mysqli->real_escape_string($_POST['nome_mesa']);
    $numero_mesa = $mysqli->real_escape_string($_POST['numero_mesa']);

    // Inserir no banco (sem id, pois é gerado automático)
    $sql = "INSERT INTO mesas (nome_mesa, numero_mesa) VALUES ('$nome_mesa', '$numero_mesa')";

    if ($mysqli->query($sql)) {
        echo "Mesa cadastrada com sucesso!";
    } else {
        echo "Erro ao cadastrar mesa: " . $mysqli->error;
    }
}
?>
