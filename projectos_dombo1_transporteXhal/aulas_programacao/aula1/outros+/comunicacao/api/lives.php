<?php
header('Content-Type: application/json');
include __DIR__ . '/../../php/conexao.php';
session_start();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'active':
        $query = "
            SELECT l.*, u.nome as autor_nome, u.foto_perfil as autor_foto
            FROM lives l
            JOIN usuarios u ON l.usuario_id = u.id
            WHERE l.status = 'ativa'
            ORDER BY l.data_inicio DESC
        ";
        $result = $mysqli->query($query);

        $html = '';
        if ($result && $result->num_rows > 0) {
            while ($live = $result->fetch_assoc()) {
                $html .= '<div class="mb-3">';
                $html .= '<div class="d-flex align-items-center mb-2">';
                $html .= '<img src="' . ($live['autor_foto'] ?? 'assets/images/default-profile.png') . '" class="rounded-circle me-2" width="30" height="30">';
                $html .= '<strong>' . $live['autor_nome'] . '</strong>';
                $html .= '<span class="badge bg-danger ms-2">AO VIVO</span>';
                $html .= '</div>';
                $html .= '<h6>' . $live['titulo'] . '</h6>';
                $html .= '<a href="live.php?watch=' . $live['id'] . '" class="btn btn-sm btn-primary">Assistir</a>';
                $html .= '</div>';
            }
        } else {
            $html = '<p class="text-muted">Nenhuma transmissão ao vivo no momento</p>';
        }
        echo $html;
        break;

    case 'previous':
        $query = "
            SELECT l.*, u.nome as autor_nome, u.foto_perfil as autor_foto
            FROM lives l
            JOIN usuarios u ON l.usuario_id = u.id
            WHERE l.status = 'encerrada'
            ORDER BY l.data_inicio DESC
            LIMIT 5
        ";
        $result = $mysqli->query($query);

        $html = '';
        if ($result && $result->num_rows > 0) {
            while ($live = $result->fetch_assoc()) {
                $html .= '<a href="live.php?watch=' . $live['id'] . '" class="list-group-item list-group-item-action">';
                $html .= '<div class="d-flex justify-content-between">';
                $html .= '<h6 class="mb-1">' . $live['titulo'] . '</h6>';
                $html .= '<small>' . formatDate($live['data_inicio']) . '</small>';
                $html .= '</div>';
                $html .= '<small class="text-muted">Por ' . $live['autor_nome'] . '</small>';
                $html .= '</a>';
            }
        } else {
            $html = '<p class="text-muted">Nenhuma transmissão anterior</p>';
        }
        echo $html;
        break;

    case 'create':
        $titulo = $mysqli->real_escape_string($_POST['titulo']);
        $descricao = $mysqli->real_escape_string($_POST['descricao'] ?? '');
        $usuario_id = intval($_SESSION['user_id']);

        $query = "
            INSERT INTO lives (usuario_id, titulo, descricao, data_inicio, status)
            VALUES ($usuario_id, '$titulo', '$descricao', NOW(), 'agendada')
        ";

        if ($mysqli->query($query)) {
            $live_id = $mysqli->insert_id;
            echo json_encode(['success' => true, 'id' => $live_id]);
        } else {
            echo json_encode(['error' => 'Erro ao criar live']);
        }
        break;

    case 'update_status':
        $id = intval($_POST['id']);
        $status = $mysqli->real_escape_string($_POST['status']);
        $data_field = ($status == 'ativa') ? 'data_inicio' : 'data_fim';

        $query = "
            UPDATE lives 
            SET status = '$status', $data_field = NOW()
            WHERE id = $id
        ";

        if ($mysqli->query($query)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Erro ao atualizar status']);
        }
        break;

    case 'delete':
        $id = intval($_POST['id']);
        $query = "DELETE FROM lives WHERE id = $id";

        if ($mysqli->query($query)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Erro ao excluir live']);
        }
        break;

    default:
        echo json_encode(['error' => 'Ação inválida']);
}

function formatDate($dateString) {
    $date = new DateTime($dateString);
    $now = new DateTime();
    $diff = $now->diff($date);

    if ($diff->days == 0) {
        return 'Hoje às ' . $date->format('H:i');
    } elseif ($diff->days == 1) {
        return 'Ontem às ' . $date->format('H:i');
    } else {
        return $date->format('d/m/Y H:i');
    }
}
?>
