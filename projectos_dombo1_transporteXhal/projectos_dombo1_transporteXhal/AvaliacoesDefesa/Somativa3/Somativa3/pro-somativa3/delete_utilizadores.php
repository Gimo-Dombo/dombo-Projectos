<?php
session_start();
if (!isset($_SESSION['utilizador_id']) || $_SESSION['categoria'] !== 'administrador') {
    header('Location: login.php');
    exit();
}

include("bancoDadosConect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $utilizador_id = $_POST['utilizador_id'];

    $sql = "DELETE FROM utilizadores WHERE id='$utilizador_id'";
    if ($conexao->query($sql) === TRUE) {
        header('Location: adminDashboard.php');
    } else {
        echo "Erro ao excluir o usuário: " . $conexao->error;
    }
}
?>

