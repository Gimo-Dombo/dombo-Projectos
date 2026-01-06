<?php
include 'php/conexao.php';
session_start();
include 'acesso.php';
verificar_acesso(['gerente']);

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $sql = "DELETE FROM mesas WHERE id = $id";

    if ($mysqli->query($sql)) {
        header('Location: listar_mesas.php');
        exit;
    } else {
        echo "Erro ao excluir: " . $mysqli->error;
    }
} else {
    echo "ID da mesa não especificado.";
}
?>
