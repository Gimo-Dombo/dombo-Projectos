<?php
header('Content-Type: application/json');
include __DIR__ . '/../../php/conexao.php';
session_start();

// Ação da requisição
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch($action) {
    case 'list':
        $conversa_id = isset($_GET['conversa_id']) ? $mysqli->real_escape_string($_GET['conversa_id']) : '';

        $sql = "
            SELECT m.*, u.nome as remetente_nome, u.foto_perfil as remetente_foto
            FROM mensagens m
            JOIN usuarios u ON m.remetente_id = u.id
            WHERE m.conversa_id = '$conversa_id'
            ORDER BY m.data_envio
        ";

        $result = $mysqli->query($sql);

        $mensagens = [];
        while ($row = $result->fetch_assoc()) {
            $mensagens[] = $row;
        }

        $html = '';
        foreach($mensagens as $msg) {
            $is_remetente = ($msg['remetente_id'] == $_SESSION['user_id']);
            $align_class = $is_remetente ? 'text-end' : 'text-start';
            $bg_class = $is_remetente ? 'bg-primary text-white' : 'bg-light';

            $html .= '<div class="mb-3 '.$align_class.'">';
            $html .= '<div class="d-flex align-items-center '.($is_remetente ? 'justify-content-end' : '').'">';

            if(!$is_remetente) {
                $html .= '<img src="'.($msg['remetente_foto'] ?? 'assets/images/default-profile.png').'" class="rounded-circle me-2" width="30" height="30">';
            }

            $html .= '<div class="p-3 rounded '.$bg_class.'" style="max-width: 70%;">';

            if($msg['tipo'] === 'texto') {
                $html .= nl2br(htmlspecialchars($msg['conteudo']));
            } elseif($msg['tipo'] === 'imagem') {
                $html .= '<img src="uploads/'.$msg['conteudo'].'" class="img-fluid rounded">';
            } elseif($msg['tipo'] === 'video') {
                $html .= '<video src="uploads/'.$msg['conteudo'].'" controls class="img-fluid rounded"></video>';
            } elseif($msg['tipo'] === 'audio') {
                $html .= '<audio src="uploads/'.$msg['conteudo'].'" controls></audio>';
            }

            $html .= '</div>';

            if($is_remetente) {
                $html .= '<img src="'.($_SESSION['foto_perfil'] ?? 'assets/images/default-profile.png').'" class="rounded-circle ms-2" width="30" height="30">';
            }

            $html .= '</div>';
            $html .= '<small class="text-muted">'.formatDate($msg['data_envio']).'</small>';
            $html .= '</div>';
        }

        if(empty($mensagens)) {
            $html = '<div class="text-center py-5">';
            $html .= '<i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>';
            $html .= '<p>Nenhuma mensagem nesta conversa</p>';
            $html .= '</div>';
        }

        echo $html;
        break;

    case 'send':
        $conversa_id = $mysqli->real_escape_string($_POST['conversa_id']);
        $tipo = $mysqli->real_escape_string($_POST['tipo']);
        $conteudo = isset($_POST['conteudo']) ? $mysqli->real_escape_string($_POST['conteudo']) : '';

        try {
            if(isset($_FILES['midia'])) {
                $uploadDir = '../uploads/';
                $fileName = uniqid().'_'.basename($_FILES['midia']['name']);
                $uploadPath = $uploadDir . $fileName;

                if(move_uploaded_file($_FILES['midia']['tmp_name'], $uploadPath)) {
                    $conteudo = $mysqli->real_escape_string($fileName);
                } else {
                    throw new Exception('Falha ao fazer upload do arquivo');
                }
            }

            $remetente_id = $_SESSION['user_id'];
            $sql = "INSERT INTO mensagens (conversa_id, remetente_id, conteudo, tipo) VALUES ('$conversa_id', '$remetente_id', '$conteudo', '$tipo')";

            if ($mysqli->query($sql)) {
                echo json_encode(['success' => true]);
            } else {
                throw new Exception('Erro ao enviar mensagem: ' . $mysqli->error);
            }

        } catch(Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;

    default:
        echo json_encode(['error' => 'Ação inválida']);
}

function formatDate($dateString) {
    $date = new DateTime($dateString);
    $now = new DateTime();
    $diff = $now->diff($date);

    if($diff->days == 0) {
        return 'Hoje às '.$date->format('H:i');
    } elseif($diff->days == 1) {
        return 'Ontem às '.$date->format('H:i');
    } else {
        return $date->format('d/m/Y H:i');
    }
}
?>
