<?php
session_start();
include __DIR__ . '/../php/conexao.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
    exit;
}

$post_id = intval($_POST['post_id'] ?? 0);
if ($post_id <= 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'ID do post inválido']);
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

// Verificar se já curtiu nos últimos 5 minutos (para evitar spam)
$sql_verifica = "SELECT id FROM likes WHERE post_id = ? AND ip_usuario = ? AND data_criacao > DATE_SUB(NOW(), INTERVAL 5 MINUTE)";
$stmt = $mysqli->prepare($sql_verifica);
$stmt->bind_param('is', $post_id, $ip);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Você já curtiu este post recentemente. Tente novamente mais tarde.']);
    exit;
}

// Adicionar like
$sql_insert = "INSERT INTO likes (post_id, ip_usuario, user_agent) VALUES (?, ?, ?)";
$stmt = $mysqli->prepare($sql_insert);
$stmt->bind_param('iss', $post_id, $ip, $user_agent);

if ($stmt->execute()) {
    // Obter novo total de likes
    $sql_count = "SELECT COUNT(*) as total FROM likes WHERE post_id = ?";
    $stmt = $mysqli->prepare($sql_count);
    $stmt->bind_param('i', $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $total = $result->fetch_assoc()['total'];
    
    echo json_encode(['sucesso' => true, 'total_likes' => $total]);
} else {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao curtir o post']);
}
?>