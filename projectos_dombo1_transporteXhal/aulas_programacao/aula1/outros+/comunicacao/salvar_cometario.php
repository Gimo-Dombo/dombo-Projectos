<?php
session_start();
include __DIR__ . '/../php/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = intval($_POST['post_id'] ?? 0);
    $nome = $mysqli->real_escape_string(trim($_POST['nome'] ?? ''));
    $mensagem = $mysqli->real_escape_string(trim($_POST['mensagem'] ?? ''));

    if ($post_id > 0 && $nome !== '' && $mensagem !== '') {
        $sql = "INSERT INTO comentarios (post_id, nome, mensagem) VALUES ($post_id, '$nome', '$mensagem')";
        if ($mysqli->query($sql)) {
            echo json_encode(['status' => 'success', 'msg' => 'Comentário salvo com sucesso.']);
            exit;
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'Erro ao salvar comentário.']);
            exit;
        }
    }
}

echo json_encode(['status' => 'error', 'msg' => 'Dados inválidos.']);
