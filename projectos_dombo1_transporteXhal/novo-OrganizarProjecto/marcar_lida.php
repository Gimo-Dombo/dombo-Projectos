<?php
include 'database.php';

// Obter ID da notificação
$id = $_GET['id'] ?? null;

if ($id) {
    $sql = "UPDATE notificacoes SET status = 'lida' WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header('Location: listar_notificacoes.php'); // Redirecionar após marcar como lida
        exit();
    } else {
        echo "Erro ao marcar como lida.";
    }
} else {
    echo "ID da notificação não informado.";
}
?>
