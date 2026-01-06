<?php
include 'database.php';
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}

// Verifica se o ID do veículo foi passado
if (isset($_GET['id'])) {
    $veiculo_id = $_GET['id'];

    // Busca o status atual do veículo
    $sql = "SELECT status FROM viaturas WHERE id = '$veiculo_id'";
    $result = mysqli_query($conn, $sql);
    $veiculo = mysqli_fetch_assoc($result);

    // Alterna o status
    $novo_status = ($veiculo['status'] == 'ativo') ? 'inativo' : 'ativo';

    // Atualiza o status no banco de dados
    $updateQuery = "UPDATE viaturas SET status = '$novo_status' WHERE id = '$veiculo_id'";

    if (mysqli_query($conn, $updateQuery)) {
        echo "Status do veículo atualizado!";
        header('Location: dashboard_proprietario.php');
        exit();
    } else {
        echo "Erro ao atualizar status: " . mysqli_error($conn);
    }
} else {
    die("ID do veículo não especificado!");
}
?>
