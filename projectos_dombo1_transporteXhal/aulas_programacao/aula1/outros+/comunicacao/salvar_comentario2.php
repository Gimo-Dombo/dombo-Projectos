<?php
header('Content-Type: application/json');

include __DIR__ . '/../php/conexao.php';

$post_id = intval($_POST['post_id'] ?? 0);
$nome = trim($_POST['nome'] ?? '');
$mensagem = trim($_POST['mensagem'] ?? '');

if ($post_id <= 0 || empty($nome) || empty($mensagem)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos']);
    exit;
}

// Inserir comentário
$sql = "INSERT INTO comentarios (post_id, nome, mensagem) VALUES ($post_id, '$nome', '$mensagem')";
if (!$mysqli->query($sql)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao salvar comentário']);
    exit;
}

echo json_encode(['sucesso' => true, 'nome' => $nome, 'mensagem' => $mensagem]);
?>
