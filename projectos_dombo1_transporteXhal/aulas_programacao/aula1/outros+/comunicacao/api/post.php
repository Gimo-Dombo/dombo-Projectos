<?php
header('Content-Type: application/json');
include __DIR__ . '/../../php/conexao.php'; // conexao.php deve conter $mysqli
session_start();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'list':
        // Verifica se o usuário está logado
        if (!isset($_SESSION['usuario_id'])) {
            echo json_encode(['error' => 'Usuário não autenticado']);
            exit;
        }

        $user_id = intval($_SESSION['usuario_id']);

        $query = "
            SELECT p.*, u.nome AS usuario_nome, u.foto_perfil AS usuario_foto,
                (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND tipo = 'like') AS likes,
                (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND tipo = 'estrela') AS estrelas,
                (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND tipo = 'coracao') AS coracoes,
                (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND usuario_id = $user_id AND tipo = 'like') > 0 AS user_liked,
                (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND usuario_id = $user_id AND tipo = 'estrela') > 0 AS user_starred,
                (SELECT COUNT(*) FROM reacoes WHERE post_id = p.id AND usuario_id = $user_id AND tipo = 'coracao') > 0 AS user_hearted
            FROM posts p
            JOIN usuarios u ON p.usuario_id = u.id
            ORDER BY p.data_postagem DESC
        ";

        $result = $mysqli->query($query);

        if (!$result) {
            echo json_encode(['error' => 'Erro ao buscar posts']);
            exit;
        }

        $posts = [];
        while ($post = $result->fetch_assoc()) {
            $posts[] = $post;
        }

        $html = '';
        foreach ($posts as $post) {
            $html .= '<div class="card mb-4">';
            $html .= '<div class="card-header bg-white">';
            $html .= '<div class="d-flex align-items-center">';
            $html .= '<img src="' . ($post['usuario_foto'] ?? 'assets/images/default-profile.png') . '" class="rounded-circle me-2" width="40" height="40">';
            $html .= '<div>';
            $html .= '<h6 class="mb-0">' . htmlspecialchars($post['usuario_nome']) . '</h6>';
            $html .= '<small class="text-muted">' . formatDate($post['data_postagem']) . '</small>';
            $html .= '</div></div></div>';

            $html .= '<div class="card-body">';

            if ($post['conteudo']) {
                $html .= '<p class="card-text">' . nl2br(htmlspecialchars($post['conteudo'])) . '</p>';
            }

            if ($post['midia']) {
                if ($post['tipo_midia'] == 'foto') {
                    $html .= '<img src="assets/uploads/' . $post['midia'] . '" class="img-fluid rounded mb-3">';
                } elseif ($post['tipo_midia'] == 'video') {
                    $html .= '<video src="assets/uploads/' . $post['midia'] . '" controls class="img-fluid rounded mb-3"></video>';
                }
            }

            $html .= '</div>';

            // Área de reações
            $html .= '<div class="card-footer bg-white">';
            $html .= '<div class="d-flex justify-content-between">';

            $html .= '<button class="btn btn-sm ' . ($post['user_liked'] ? 'btn-primary' : 'btn-outline-primary') . ' btn-like" data-post-id="' . $post['id'] . '">';
            $html .= '<i class="fas fa-thumbs-up"></i> Like <span class="badge bg-secondary">' . $post['likes'] . '</span>';
            $html .= '</button>';

            $html .= '<button class="btn btn-sm ' . ($post['user_starred'] ? 'btn-warning' : 'btn-outline-warning') . ' btn-star" data-post-id="' . $post['id'] . '">';
            $html .= '<i class="fas fa-star"></i> Estrela <span class="badge bg-secondary">' . $post['estrelas'] . '</span>';
            $html .= '</button>';

            $html .= '<button class="btn btn-sm ' . ($post['user_hearted'] ? 'btn-danger' : 'btn-outline-danger') . ' btn-heart" data-post-id="' . $post['id'] . '">';
            $html .= '<i class="fas fa-heart"></i> Coração <span class="badge bg-secondary">' . $post['coracoes'] . '</span>';
            $html .= '</button>';

            $html .= '</div></div></div>';
        }

        if (empty($posts)) {
            $html = '<div class="text-center py-5">';
            $html .= '<i class="fas fa-newspaper fa-3x text-muted mb-3"></i>';
            $html .= '<h5>Nenhum post encontrado</h5>';
            $html .= '<p>Seja o primeiro a postar algo!</p>';
            $html .= '</div>';
        }

        echo $html;
        break;

    case 'create':
        echo json_encode(['error' => 'Use o formulário de postagem']);
        break;

    default:
        echo json_encode(['error' => 'Ação inválida']);
}

function formatDate($dateString)
{
    $date = new DateTime($dateString);
    $now = new DateTime();
    $diff = $now->diff($date);

    if ($diff->days == 0) {
        if ($diff->h == 0) {
            return $diff->i . ' min atrás';
        } else {
            return $diff->h . ' h atrás';
        }
    } elseif ($diff->days == 1) {
        return 'Ontem às ' . $date->format('H:i');
    } else {
        return $date->format('d/m/Y H:i');
    }
}
?>
  