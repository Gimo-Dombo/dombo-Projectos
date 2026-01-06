<?php
session_start();
include __DIR__ . '/../php/conexao.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método inválido']);
    exit;
}

$post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
$ip = $_SERVER['REMOTE_ADDR'] ?? '';

if ($post_id <= 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'ID do post inválido']);
    exit;
}

// Verificar se já curtiu
$post_id_esc = $post_id;
$ip_esc = $mysqli->real_escape_string($ip);

$sql_check = "SELECT COUNT(*) AS total FROM likes WHERE post_id = $post_id_esc AND ip_usuario = '$ip_esc'";
$res_check = $mysqli->query($sql_check);
if ($res_check) {
    $row = $res_check->fetch_assoc();
    if ($row['total'] > 0) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Você já curtiu este post']);
        exit;
    }
} else {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao verificar like']);
    exit;
}

// Inserir like
$sql_insert = "INSERT INTO likes (post_id, ip_usuario) VALUES ($post_id_esc, '$ip_esc')";
if ($mysqli->query($sql_insert)) {
    // Contar total likes atualizados
    $sql_count = "SELECT COUNT(*) AS total FROM likes WHERE post_id = $post_id_esc";
    $res_count = $mysqli->query($sql_count);
    $total_likes = 0;
    if ($res_count) {
        $row_count = $res_count->fetch_assoc();
        $total_likes = intval($row_count['total']);
    }
    echo json_encode(['sucesso' => true, 'total_likes' => $total_likes]);
} else {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao salvar like']);
}
?>
