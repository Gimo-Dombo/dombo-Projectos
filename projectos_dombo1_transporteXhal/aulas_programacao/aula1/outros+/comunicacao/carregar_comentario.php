<?php
header('Content-Type: application/json');

include __DIR__ . '/../php/conexao.php';

$post_id = intval($_GET['post_id'] ?? 0);

if ($post_id <= 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Post inválido']);
    exit;
}

$sql = "SELECT nome, mensagem FROM comentarios WHERE post_id = $post_id ORDER BY data ASC";
$result = $mysqli->query($sql);

$comentarios = [];
while ($row = $result->fetch_assoc()) {
    $comentarios[] = ['nome' => $row['nome'], 'mensagem' => $row['mensagem']];
}

echo json_encode(['sucesso' => true, 'comentarios' => $comentarios]);
?>
