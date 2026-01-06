<?php
session_start();
include __DIR__ . '/../php/conexao.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método inválido']);
    exit;
}

$post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
$nome = $_POST['nome'] ?? '';
$mensagem = $_POST['mensagem'] ?? '';

if ($post_id <= 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'ID do post inválido']);
    exit;
}
if (empty(trim($nome)) || empty(trim($mensagem))) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Nome e mensagem são obrigatórios']);
    exit;
}

$nome_esc = $mysqli->real_escape_string(trim($nome));
$mensagem_esc = $mysqli->real_escape_string(trim($mensagem));
$data_comentario = date('Y-m-d H:i:s');

$sql = "INSERT INTO comentarios (post_id, nome, mensagem, data_comentario) 
        VALUES ($post_id, '$nome_esc', '$mensagem_esc', '$data_comentario')";

if ($mysqli->query($sql)) {
    echo json_encode(['sucesso' => true]);
} else {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao salvar comentário']);
}
?>
