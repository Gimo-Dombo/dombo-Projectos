<?php
session_start();
if (!isset($_SESSION['utilizador_id'])) {
    header('Location: login.php');
    exit();
}

include("bd.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tarefa_id = $_POST['tarefa_id'];

    $sql = "DELETE FROM  lista_tarefa WHERE id='$tarefa_id'";
    if ($conexao->query($sql) === TRUE) {
        header('Location: dashboard3.php');
    } else {
        echo "Erro ao excluir a tarefa: " . $conn->error;
    }
}

?>
