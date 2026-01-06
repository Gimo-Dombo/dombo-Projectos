<?php
header('Content-Type: application/json');
include __DIR__ . '/../../php/conexao.php';

session_start();

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'list':
        $user_id = isset($_SESSION['usuario_id']) ? (int) $_SESSION['usuario_id'] : 0;

        $sql = "
            SELECT p.*, u.nome as usuario_nome, u.foto_perfil as usuario_foto,
                   (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND tipo = 'like') as likes,
                   (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND tipo = 'estrela') as estrelas,
                   (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND tipo = 'coracao') as coracoes,
                   (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND usuario_id = $user_id AND tipo = 'like') as user_liked,
                   (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND usuario_id = $user_id AND tipo = 'estrela') as user_starred,
                   (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND usuario_id = $user_id AND tipo = 'coracao') as user_hearted
            FROM posts p
            JOIN usuarios u ON p.usuario_id = u.id
            ORDER BY p.data_postagem DESC
        ";

        $result = $mysqli->query($sql);
        $html = '';

        if ($result && $result->num_rows > 0) {
            while ($post = $result->fetch_assoc()) {
                $html .= '<div class="card mb-4">';
                $html .= '<div class="card-header bg-white">';
                $html .= '<div class="d-flex align-items-center">';
                $html .= '<img src="'.($post['usuario_foto'] ?? 'assets/images/default-profile.png').'" class="rounded-circle me-2" width="40" height="40">';
                $html .= '<div>';
                $html .= '<h6 class="mb-0">'.$post['usuario_nome'].'</h6>';
                $html .= '<small class="text-muted">'.formatDate($post['data_postagem']).'</small>';
                $html .= '</div></div></div>';

                $html .= '<div class="card-body">';
                if ($post['conteudo']) {
                    $html .= '<p class="card-text">'.nl2br(htmlspecialchars($post['conteudo'])).'</p>';
                }
                if ($post['midia']) {
                    if ($post['tipo_midia'] === 'foto') {
                        $html .= '<img src="assets/uploads/'.$post['midia'].'" class="img-fluid rounded mb-3">';
                    } elseif ($post['tipo_midia'] === 'video') {
                        $html .= '<video src="assets/uploads/'.$post['midia'].'" controls class="img-fluid rounded mb-3"></video>';
                    }
                }
                $html .= '</div>';

                $html .= '<div class="card-footer bg-white">';
                $html .= '<div class="d-flex justify-content-between">';
                $html .= '<button class="btn btn-sm '.($post['user_liked'] ? 'btn-primary' : 'btn-outline-primary').' btn-like" data-post-id="'.$post['id'].'">';
                $html .= '<i class="fas fa-thumbs-up"></i> Like <span class="badge bg-secondary">'.$post['likes'].'</span>';
                $html .= '</button>';

                $html .= '<button class="btn btn-sm '.($post['user_starred'] ? 'btn-warning' : 'btn-outline-warning').' btn-star" data-post-id="'.$post['id'].'">';
                $html .= '<i class="fas fa-star"></i> Estrela <span class="badge bg-secondary">'.$post['estrelas'].'</span>';
                $html .= '</button>';

                $html .= '<button class="btn btn-sm '.($post['user_hearted'] ? 'btn-danger' : 'btn-outline-danger').' btn-heart" data-post-id="'.$post['id'].'">';
                $html .= '<i class="fas fa-heart"></i> Coração <span class="badge bg-secondary">'.$post['coracoes'].'</span>';
                $html .= '</button>';

                $html .= '</div></div></div>';
            }
        } else {
            $html .= '<div class="text-center py-5">';
            $html .= '<i class="fas fa-newspaper fa-3x text-muted mb-3"></i>';
            $html .= '<h5>Nenhum post encontrado</h5>';
            $html .= '<p>Seja o primeiro a postar algo!</p>';
            $html .= '</div>';
        }

        echo $html;
        break;

    case 'react':
        if (!isset($_POST['post_id'], $_POST['tipo'], $_SESSION['user_id'])) {
            echo json_encode(['error' => 'Dados incompletos']);
            exit;
        }

        $post_id = (int) $_POST['post_id'];
        $tipo = $mysqli->real_escape_string($_POST['tipo']);
        $user_id = (int) $_SESSION['user_id'];

        $sql = "SELECT id FROM reacoes WHERE post_id = $post_id AND usuario_id = $user_id AND tipo = '$tipo'";
        $result = $mysqli->query($sql);

        if ($result && $result->num_rows > 0) {
            $sql = "DELETE FROM reacoes WHERE post_id = $post_id AND usuario_id = $user_id AND tipo = '$tipo'";
            if ($mysqli->query($sql)) {
                echo json_encode(['action' => 'removed']);
            } else {
                echo json_encode(['error' => 'Erro ao remover reação']);
            }
        } else {
            $sql = "INSERT INTO reacoes (post_id, usuario_id, tipo) VALUES ($post_id, $user_id, '$tipo')";
            if ($mysqli->query($sql)) {
                echo json_encode(['action' => 'added']);
            } else {
                echo json_encode(['error' => 'Erro ao adicionar reação']);
            }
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
        return $diff->h > 0 ? $diff->h . ' h atrás' : $diff->i . ' min atrás';
    } elseif ($diff->days == 1) {
        return 'Ontem às ' . $date->format('H:i');
    } else {
        return $date->format('d/m/Y H:i');
    }
}
?>
