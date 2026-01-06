<?php
session_start();
require __DIR__ . '/../../../php/conexao.php';

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("HTTP/1.1 401 Unauthorized");
    exit(json_encode(['error' => 'Não autorizado']));
}

$uid = (int)$_SESSION['usuario_id'];

// Configurar cabeçalho para retornar JSON
header('Content-Type: application/json');

// Endpoint para contar notificações não lidas
if (isset($_GET['count'])) {
    $sql = "SELECT COUNT(*) as count FROM notificacoes 
            WHERE usuario_id = ? AND lida = 0";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    echo json_encode($result);
    exit;
}

// Endpoint para listar notificações
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

$sql = "SELECT id, mensagem, icone, DATE_FORMAT(data_criacao, '%d/%m/%Y %H:%i') as data, lida 
        FROM notificacoes 
        WHERE usuario_id = ? 
        ORDER BY data_criacao DESC 
        LIMIT ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ii", $uid, $limit);
$stmt->execute();
$result = $stmt->get_result();

$notificacoes = [];
while ($row = $result->fetch_assoc()) {
    $notificacoes[] = [
        'id' => $row['id'],
        'mensagem' => htmlspecialchars($row['mensagem']),
        'icone' => $row['icone'] ?: 'bell',
        'data' => $row['data'],
        'lida' => (bool)$row['lida']
    ];
}

$stmt->close();

// Marcar notificações como lidas se necessário
if (isset($_GET['mark_as_read'])) {
    $sql = "UPDATE notificacoes SET lida = 1 
            WHERE usuario_id = ? AND lida = 0";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $stmt->close();
}

echo json_encode($notificacoes);