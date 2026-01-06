<?php
include 'db.php';
session_start();

/* if ($_SESSION['categoria'] !== 'admin') {
    header('Location: index.php');
    exit();
}
    */

$tarefaId = $_GET['id'];
$sqlDelete = "DELETE FROM tarefas WHERE id = '$tarefaId'";

if (mysqli_query($mysqli, $sqlDelete)) {
    echo "Tarefa excluída com sucesso!";
    header('Location: tarefas.php');
} else {
    echo "Erro ao excluir tarefa.";
}
?>