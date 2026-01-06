<?php
include 'database.php';
session_start();

// Verifica se o usuário está logado e é proprietário
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}

// Verifica se o ID do veículo foi passado
if (isset($_GET['id'])) {
    $veiculo_id = $_GET['id'];

    // Excluir todos os motoristas relacionados a esse veículo
    $deleteMotoristasQuery = "DELETE FROM motoristas11 WHERE viatura_id = '$veiculo_id'";
    mysqli_query($conn, $deleteMotoristasQuery);

    // Excluir todas as tarefas associadas ao veículo (se ainda não tiver feito isso)
    $deleteTarefasQuery = "DELETE FROM tarefas WHERE viatura_id = '$veiculo_id'";
    mysqli_query($conn, $deleteTarefasQuery);

    // Agora exclui o veículo
    $deleteQuery = "DELETE FROM viaturas WHERE id = '$veiculo_id'";

    if (mysqli_query($conn, $deleteQuery)) {
        echo "Veículo removido com sucesso!";
        header('Location: proprietario_dashboardExp.php');
        exit();
    } else {
        echo "Erro ao remover veículo: " . mysqli_error($conn);
    }
} else {
    die("ID do veículo não especificado!");
}
?>
