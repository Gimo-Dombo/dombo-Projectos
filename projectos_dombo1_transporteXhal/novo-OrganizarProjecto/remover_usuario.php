<?php
include('database.php');

// Verificando se o ID do usuário foi passado na URL
if (isset($_GET['id'])) {
    $usuarioId = $_GET['id'];

    // Deleta o usuário da base de dados
    $deleteQuery = "DELETE FROM usuarios WHERE id = '$usuarioId'";

    if (mysqli_query($conn, $deleteQuery)) {
        echo "Usuário removido com sucesso!";
        header('Location: adminDashboard_usuarios.php'); // Redireciona para a página principal após remoção
        exit;
    } else {
        echo "Erro ao remover o usuário: " . mysqli_error($conn);
    }
} else {
    die("ID do usuário não especificado!");
}
?>
