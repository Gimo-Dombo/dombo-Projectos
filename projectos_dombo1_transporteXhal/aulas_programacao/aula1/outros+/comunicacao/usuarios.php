<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['error' => 'Usuário não autenticado']);
    exit();
}

include __DIR__ . '/../php/conexao.php';

// Verifica se o usuário tem permissão para acessar esta página
if (!isset($_SESSION['cargo']) || $_SESSION['cargo'] !== 'patrao') {
    echo json_encode(['error' => 'Acesso negado']);
    exit();
}

// Verifica se a conexão com o banco de dados foi estabelecida
if (!$mysqli || $mysqli->connect_error) {
    echo json_encode(['error' => 'Erro ao conectar ao banco de dados']);
    exit();
}

// Obtém a ação
$action = $_GET['action'] ?? '';
if (!in_array($action, ['online', 'all'])) {
    echo json_encode(['error' => 'Ação inválida']);
    exit();
}

switch ($action) {
    case 'online':
        // Lista usuários online
        $sql = "SELECT id, nome, foto_perfil, cargo FROM usuarios WHERE online = TRUE ORDER BY nome";
        $result = $mysqli->query($sql);

        $html = '';
        while ($user = $result->fetch_assoc()) {
            $html .= '<div class="d-flex align-items-center mb-2">';
            $html .= '<img src="'.($user['foto_perfil'] ?? 'assets/images/default-profile.png').'" class="rounded-circle me-2" width="40" height="40">';
            $html .= '<div>';
            $html .= '<strong>'.$user['nome'].'</strong>';
            $html .= '<small class="d-block text-muted">'.$user['cargo'].'</small>';
            $html .= '</div></div>';
        }

        if ($result->num_rows === 0) {
            $html = '<p class="text-muted">Nenhum usuário online</p>';
        }

        echo $html;
        break;

    case 'all':
        // Lista todos os usuários para seleção em nova conversa
        $user_id = $_SESSION['user_id'];
        $sql = "SELECT id, nome, foto_perfil, cargo FROM usuarios WHERE id != '$user_id' ORDER BY nome";
        $result = $mysqli->query($sql);

        $html = '';
        while ($user = $result->fetch_assoc()) {
            $html .= '<div class="form-check">';
            $html .= '<input class="form-check-input participante-checkbox" type="checkbox" value="'.$user['id'].'" id="user-'.$user['id'].'">';
            $html .= '<label class="form-check-label d-flex align-items-center" for="user-'.$user['id'].'">';
            $html .= '<img src="'.($user['foto_perfil'] ?? 'assets/images/default-profile.png').'" class="rounded-circle me-2" width="30" height="30">';
            $html .= $user['nome'].' <small class="text-muted ms-2">('.$user['cargo'].')</small>';
            $html .= '</label></div>';
        }

        echo $html;
        break;

    default:
        echo json_encode(['error' => 'Ação inválida']);
}

$mysqli->close();
?>