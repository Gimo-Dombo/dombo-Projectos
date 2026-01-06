<?php
header('Content-Type: application/json');

include __DIR__ . '/../php/conexao.php';

$post_id = intval($_POST['post_id'] ?? 0);
if ($post_id <= 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Post inválido']);
    exit;
}

// Atualizar total_likes somando 1
$sql = "UPDATE posts SET total_likes = total_likes + 1 WHERE id = $post_id";
if (!$mysqli->query($sql)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao atualizar likes']);
    exit;
}

// Buscar total_likes atualizado
$result = $mysqli->query("SELECT total_likes FROM posts WHERE id = $post_id");
$row = $result->fetch_assoc();

echo json_encode(['sucesso' => true, 'total_likes' => intval($row['total_likes'])]);
?>
