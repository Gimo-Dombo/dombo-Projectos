<?php
include 'db.php';
session_start();

// Verificar se o usuário é proprietário
/* if ($_SESSION['tipo'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}
    

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login22.php');
    exit();
}
    */

// Remover veículo
$veiculo_id = $_GET['id'];
$sql = "DELETE FROM viaturas WHERE id = $veiculo_id AND proprietario_id = {$_SESSION['usuario_id']}";

if (mysqli_query($mysqli, $sql)) {
    header('Location: proprietario_dashboard.php');
    exit();
} else {
    echo "Erro ao remover veículo: " . mysqli_error($mysqli);
}
?>
