<?php
session_start();
include __DIR__ . '/../php/conexao.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
    exit;
}

$post_id = intval($_POST['post_id'] ?? 0);
$nome = trim($_POST['nome'] ?? '');
$mensagem = trim($_POST['mensagem'] ?? '');

// Validações
if ($post_id <= 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'ID do post inválido']);
    exit;
}

if (empty($nome) || strlen($nome) < 2) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'O nome deve ter pelo menos 2 caracteres']);
    exit;
}

if (empty($mensagem) || strlen($mensagem) < 5) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'O comentário deve ter pelo menos 5 caracteres']);
    exit;
}

// Verificar se o post existe
$sql_verifica = "SELECT id FROM posts WHERE id = " . intval($post_id);
$result = $mysqli->query($sql_verifica);

if (!$result || $result->num_rows === 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Post não encontrado']);
    exit;
}

// Inserir comentário
$ip = $mysqli->real_escape_string($_SERVER['REMOTE_ADDR'] ?? '');
$nome_esc = $mysqli->real_escape_string($nome);
$mensagem_esc = $mysqli->real_escape_string($mensagem);

$sql_insert = "INSERT INTO comentarios (post_id, nome, mensagem, ip_usuario) VALUES ($post_id, '$nome_esc', '$mensagem_esc', '$ip')";

if ($mysqli->query($sql_insert)) {
    echo json_encode(['sucesso' => true]);
} else {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao enviar comentário']);
}
?>
