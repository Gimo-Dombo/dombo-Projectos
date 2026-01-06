<?php
header('Content-Type: application/json');
include __DIR__ . '/../../php/conexao.php';
session_start();

//$action = $_GET['action'] ?? $_POST['action'] ?? '';
//$action = filter_var($_GET['action'] ?? $_POST['action'] ?? '', FILTER_SANITIZE_STRING);
$action = htmlspecialchars($_GET['action'] ?? $_POST['action'] ?? '', ENT_QUOTES, 'UTF-8');


switch($action) {
    case 'list':
        // Lista conversas do usuário
        $user_id = $_SESSION['usuario_id'];
        
        $sql = "
            SELECT c.id, c.titulo, c.tipo, u.nome as criador, 
                   (SELECT COUNT(*) FROM mensagens WHERE conversa_id = c.id) as total_mensagens,
                   (SELECT MAX(data_envio) FROM mensagens WHERE conversa_id = c.id) as ultima_mensagem
            FROM conversas c
            JOIN participantes_conversa pc ON c.id = pc.conversa_id
            JOIN usuarios u ON c.criador_id = u.id
            WHERE pc.usuario_id = '$user_id'
            ORDER BY ultima_mensagem DESC
        ";

        $result = $mysqli->query($sql);
        $conversas = $result->fetch_all(MYSQLI_ASSOC);

        $html = '';
        foreach($conversas as $conversa) {
            $titulo = $conversa['titulo'] ?? 'Conversa com '.$conversa['criador'];
            if($conversa['tipo'] === 'privada') {
                // Para conversas privadas, pega o nome do outro participante
                $sql2 = "
                    SELECT u.nome 
                    FROM participantes_conversa pc
                    JOIN usuarios u ON pc.usuario_id = u.id
                    WHERE pc.conversa_id = '{$conversa['id']}' AND pc.usuario_id != '$user_id'
                ";
                $result2 = $mysqli->query($sql2);
                $outro_participante = $result2->fetch_assoc();
                $titulo = 'Conversa com '.$outro_participante['nome'];
            }

            $html .= '<div class="conversa-item p-3 border-bottom" data-id="'.$conversa['id'].'" data-titulo="'.htmlspecialchars($titulo).'" style="cursor: pointer;">';
            $html .= '<div class="d-flex justify-content-between">';
            $html .= '<strong>'.$titulo.'</strong>';
            $html .= '<small class="text-muted">'.formatDate($conversa['ultima_mensagem']).'</small>';
            $html .= '</div>';
            $html .= '<small class="text-muted">'.$conversa['total_mensagens'].' mensagens</small>';
            $html .= '</div>';
        }

        if(empty($conversas)) {
            $html = '<p class="text-muted p-3">Nenhuma conversa encontrada</p>';
        }

        echo $html;
        break;

    case 'create':
        // Cria nova conversa
        $tipo = $_POST['tipo'];
        $titulo = $_POST['titulo'] ?? null;
        $participantes = $_POST['participantes'] ?? [];

        $sql = "INSERT INTO conversas (titulo, tipo, criador_id) VALUES ('$titulo', '$tipo', '$user_id')";
        if($mysqli->query($sql)) {
            $conversa_id = $mysqli->insert_id;

            // Adiciona o criador como participante
            $sql = "INSERT INTO participantes_conversa (conversa_id, usuario_id) VALUES ('$conversa_id', '$user_id')";
            $mysqli->query($sql);

            // Adiciona os outros participantes
            foreach($participantes as $participante_id) {
                $sql = "INSERT INTO participantes_conversa (conversa_id, usuario_id) VALUES ('$conversa_id', '$participante_id')";
                $mysqli->query($sql);
            }

            echo json_encode(['success' => true, 'id' => $conversa_id]);
        } else {
            echo json_encode(['error' => $mysqli->error]);
        }
        break;

    default:
        echo json_encode(['error' => 'Ação inválida']);
}

function formatDate($dateString) {
    if(!$dateString) return '';
    
    $date = new DateTime($dateString);
    $now = new DateTime();
    $diff = $now->diff($date);
    
    if($diff->days == 0) {
        return $date->format('H:i');
    } elseif($diff->days == 1) {
        return 'Ontem';
    } elseif($diff->days < 7) {
        return $date->format('l'); // Dia da semana
    } else {
        return $date->format('d/m/Y');
    }
}
?>