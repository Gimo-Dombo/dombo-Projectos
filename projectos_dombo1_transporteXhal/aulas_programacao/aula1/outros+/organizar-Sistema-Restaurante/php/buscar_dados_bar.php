<?php
include __DIR__ . '/../../php/conexao.php'; 

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']); // Garante que o valor seja um número inteiro
    $sql = "SELECT * FROM cardapio_bar WHERE id = $id";
    $resultado = mysqli_query($mysqli, $sql);

    if ($row = mysqli_fetch_assoc($resultado)) {
        echo json_encode($row);
    } else {
        echo json_encode([]);
    }
} else {
    echo json_encode(['erro' => 'ID inválido ou não fornecido']);
}
?>

