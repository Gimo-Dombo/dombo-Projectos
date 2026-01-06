<?php
session_start();
include __DIR__ . '/../php/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = intval($_POST['post_id'] ?? 0);
    $ip = $_SERVER['REMOTE_ADDR'];

    if ($post_id > 0) {
        // Tenta inserir like, evita duplicado pelo ip e post_id (unique key)
        $sql = "INSERT INTO likes (post_id, ip_usuario) VALUES ($post_id, '$ip') ON DUPLICATE KEY UPDATE data_like = NOW()";
        if ($mysqli->query($sql)) {
            // Conta total de likes atuais
            $result = $mysqli->query("SELECT COUNT(*) as total FROM likes WHERE post_id = $post_id");
            $total = $result->fetch_assoc()['total'] ?? 0;
            echo json_encode(['status' => 'success', 'total_likes' => $total]);
            exit;
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'Erro ao salvar like.']);
            exit;
        }
    }
}

echo json_encode(['status' => 'error', 'msg' => 'Dados inválidos.']);
