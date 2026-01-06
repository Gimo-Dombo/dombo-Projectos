<?php
session_start();
require __DIR__ . '/../../php/conexao.php';
header('Content-Type: application/json');

// Verificar autenticação
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Não autorizado']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Estabelecer conexão com MySQLi
//$mysqli = include __DIR__ . '/../../php/conexao.php';

try {
    switch ($action) {
        case 'create':
            // Criar nova entrada de mídia
            $sql = "INSERT INTO midias 
                (usuario_id, titulo, descricao, tipo, status, data_criacao) 
                VALUES (
                    " . $_SESSION['usuario_id'] . ",
                    '" . $mysqli->real_escape_string($_POST['titulo']) . "',
                    '" . $mysqli->real_escape_string($_POST['descricao']) . "',
                    '" . $mysqli->real_escape_string($_POST['tipo']) . "',
                    'preparando', 
                    NOW()
                )";
            
            if (!$mysqli->query($sql)) {
                throw new Exception('Erro ao criar mídia: ' . $mysqli->error);
            }
            
            echo json_encode(['success' => true, 'id' => $mysqli->insert_id]);
            break;
            
        case 'upload':
            // Upload do arquivo de mídia
            if (!isset($_FILES['media'])) {
                throw new Exception('Nenhum arquivo enviado');
            }
            
            $midiaId = (int)$_POST['id'];
            $tipo = $mysqli->real_escape_string($_POST['type']);
            $ext = $tipo === 'photo' ? 'jpg' : 'webm';
            $pasta = __DIR__ . '/../../uploads/' . $_SESSION['usuario_id'] . '/';
            
            if (!file_exists($pasta)) {
                mkdir($pasta, 0777, true);
            }
            
            $nomeArquivo = 'midia_' . $midiaId . '.' . $ext;
            $caminhoCompleto = $pasta . $nomeArquivo;
            
            if (!move_uploaded_file($_FILES['media']['tmp_name'], $caminhoCompleto)) {
                throw new Exception('Falha ao salvar arquivo');
            }
            
            // Atualizar banco de dados
            $duracao = ($tipo === 'video' && isset($_POST['duration'])) ? (float)$_POST['duration'] : 'NULL';
            $caminho = 'uploads/' . $_SESSION['usuario_id'] . '/' . $nomeArquivo;
            
            $sql = "UPDATE midias SET 
                caminho = '" . $mysqli->real_escape_string($caminho) . "', 
                status = 'concluído',
                data_conclusao = NOW(),
                duracao = " . ($duracao !== 'NULL' ? $duracao : 'NULL') . "
                WHERE id = " . $midiaId . " AND usuario_id = " . $_SESSION['usuario_id'];
            
            if (!$mysqli->query($sql)) {
                throw new Exception('Erro ao atualizar mídia: ' . $mysqli->error);
            }
            
            echo json_encode(['success' => true, 'caminho' => $caminhoCompleto]);
            break;
            
        case 'update_status':
            // Atualizar status da mídia
            $status = $mysqli->real_escape_string($_POST['status']);
            $id = (int)$_POST['id'];
            
            $sql = "UPDATE midias SET 
                status = '" . $status . "',
                data_conclusao = IF('" . $status . "' = 'encerrada', NOW(), data_conclusao)
                WHERE id = " . $id . " AND usuario_id = " . $_SESSION['usuario_id'];
            
            if (!$mysqli->query($sql)) {
                throw new Exception('Erro ao atualizar status: ' . $mysqli->error);
            }
            
            echo json_encode(['success' => true]);
            break;
            
        case 'list':
            // Listar mídias com filtro
            $filtro = isset($_GET['filter']) ? $mysqli->real_escape_string($_GET['filter']) : 'all';
            $where = "WHERE usuario_id = " . $_SESSION['usuario_id'];
            
            if ($filtro !== 'all') {
                $where .= " AND tipo = '" . $filtro . "'";
            }
            
            $sql = "SELECT 
                id, titulo, descricao, tipo, caminho, status, 
                DATE_FORMAT(data_criacao, '%d/%m/%Y %H:%i') as data_formatada,
                duracao
                FROM midias $where ORDER BY data_criacao DESC LIMIT 50";
            
            $result = $mysqli->query($sql);
            if (!$result) {
                throw new Exception('Erro ao listar mídias: ' . $mysqli->error);
            }
            
            // Gerar HTML da lista
            $html = '';
            while ($midia = $result->fetch_assoc()) {
                $badgeClass = [
                    'photo' => 'bg-success',
                    'video' => 'bg-primary',
                    'live' => 'bg-danger'
                ][$midia['tipo']] ?? 'bg-secondary';
                
                $icon = [
                    'photo' => 'fa-camera',
                    'video' => 'fa-video',
                    'live' => 'fa-broadcast-tower'
                ][$midia['tipo']] ?? 'fa-file';
                
                $duracao = $midia['duracao'] ? 
                    '<small class="text-muted ms-2">' . gmdate("i:s", $midia['duracao']) . '</small>' : '';
                
                $html .= '<a href="#" class="list-group-item list-group-item-action media-item" 
                    data-id="' . $midia['id'] . '" data-type="' . $midia['tipo'] . '">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">
                            <i class="fas ' . $icon . ' me-2"></i>
                            ' . htmlspecialchars($midia['titulo']) . '
                        </h6>
                        <span class="badge ' . $badgeClass . '">' . 
                            ($midia['tipo'] === 'photo' ? 'Foto' : 
                            ($midia['tipo'] === 'video' ? 'Vídeo' : 'Transmissão')) . '
                        </span>
                    </div>
                    <p class="mb-1">' . nl2br(htmlspecialchars($midia['descricao'] ?? '')) . '</p>
                    <small class="text-muted">' . $midia['data_formatada'] . $duracao . '</small>
                </a>';
            }
            
            if (empty($html)) {
                $html = '<div class="text-center py-4 text-muted">
                    <i class="far fa-folder-open fa-2x mb-2"></i>
                    <p>Nenhuma mídia encontrada</p>
                </div>';
            }
            
            echo $html;
            $result->free();
            break;
            
        case 'get':
            // Obter detalhes de uma mídia específica
            $id = (int)$_GET['id'];
            $sql = "SELECT * FROM midias WHERE id = $id AND usuario_id = " . $_SESSION['usuario_id'];
            
            $result = $mysqli->query($sql);
            if (!$result) {
                throw new Exception('Erro ao buscar mídia: ' . $mysqli->error);
            }
            
            $midia = $result->fetch_assoc();
            if (!$midia) {
                throw new Exception('Mídia não encontrada');
            }
            
            echo json_encode(['success' => true, 'data' => $midia]);
            $result->free();
            break;
            
        case 'delete':
            // Excluir mídia (apenas se ainda não foi concluída)
            $id = (int)$_POST['id'];
            $sql = "DELETE FROM midias 
                WHERE id = $id AND usuario_id = " . $_SESSION['usuario_id'] . " AND status = 'preparando'";
            
            if (!$mysqli->query($sql)) {
                throw new Exception('Erro ao excluir mídia: ' . $mysqli->error);
            }
            
            if ($mysqli->affected_rows === 0) {
                throw new Exception('Nenhuma mídia foi excluída - verifique se o status é "preparando"');
            }
            
            echo json_encode(['success' => true]);
            break;
            
        default:
            throw new Exception('Ação inválida');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} finally {
    if (isset($mysqli)) {
        $mysqli->close();
    }
}