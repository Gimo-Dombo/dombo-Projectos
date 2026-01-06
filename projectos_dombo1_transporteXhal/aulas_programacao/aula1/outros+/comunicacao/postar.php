<?php
session_start();
include __DIR__ . '/../php/conexao.php';

// Verifica permissões
if(!isset($_SESSION['cargo'])) {
    header('Location: login.php');
    exit;
}

// Se o cargo não for patrão, redireciona
if($_SESSION['cargo'] !== 'patrao') {
    header('Location: index2.php');
    exit;
}   

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conteudo = $mysqli->real_escape_string($_POST['conteudo'] ?? '');
    $tipo_midia = $_POST['tipo_midia'] ?? null;

    $mysqli->begin_transaction();
    
    $midia_path = null;

    try {
        // Upload de mídia
        if(isset($_FILES['midia']) && $_FILES['midia']['error'] == UPLOAD_ERR_OK) {
            $uploadDir = 'assets/uploads/';
            if(!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileName = uniqid() . '_' . basename($_FILES['midia']['name']);
            $uploadPath = $uploadDir . $fileName;

            $fileType = strtolower(pathinfo($uploadPath, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'mov', 'webm'];

            if(in_array($fileType, $allowedTypes)) {
                if(move_uploaded_file($_FILES['midia']['tmp_name'], $uploadPath)) {
                    $midia_path = $mysqli->real_escape_string($fileName);
                    $tipo_midia = in_array($fileType, ['mp4', 'mov', 'webm']) ? 'video' : 'foto';
                } else {
                    throw new Exception('Erro ao fazer upload do arquivo.');
                }
            } else {
                throw new Exception('Tipo de arquivo não permitido.');
            }
        }

        $usuario_id = intval($_SESSION['user_id']);
        $midia_sql = $midia_path ? "'$midia_path'" : "NULL";
        $tipo_midia_sql = $tipo_midia ? "'".$mysqli->real_escape_string($tipo_midia)."'" : "NULL";

        // Inserir post
        $query = "INSERT INTO posts (usuario_id, conteudo, midia, tipo_midia) VALUES ($usuario_id, '$conteudo', $midia_sql, $tipo_midia_sql)";
        if(!$mysqli->query($query)) {
            throw new Exception('Erro ao inserir post: ' . $mysqli->error);
        }
        $post_id = $mysqli->insert_id;

        // Processar menções
        preg_match_all('/@(\w+)/', $conteudo, $mencoes);
        if(!empty($mencoes[1])) {
            foreach($mencoes[1] as $username) {
                $username = $mysqli->real_escape_string($username);
                $result = $mysqli->query("SELECT id FROM usuarios WHERE nome = '$username'");
                if($user = $result->fetch_assoc()) {
                    $id_destino = intval($user['id']);
                    $query_notif = "INSERT INTO notificacoes (usuario_id, tipo, post_id, remetente_id) VALUES ($id_destino, 'mencao', $post_id, $usuario_id)";
                    $mysqli->query($query_notif);
                }
            }
        }

        // Processar hashtags
        preg_match_all('/#(\w+)/', $conteudo, $hashtags);
        if(!empty($hashtags[1])) {
            foreach($hashtags[1] as $tag) {
                $tag = strtolower($mysqli->real_escape_string($tag));
                $mysqli->query("INSERT IGNORE INTO hashtags (tag) VALUES ('$tag')");

                // Pega o id da hashtag inserida ou existente
                $result_tag = $mysqli->query("SELECT id FROM hashtags WHERE tag = '$tag'");
                if($tag_row = $result_tag->fetch_assoc()) {
                    $tag_id = intval($tag_row['id']);
                    $mysqli->query("INSERT INTO post_hashtags (post_id, hashtag_id) VALUES ($post_id, $tag_id)");
                }
            }
        }

        $mysqli->commit();
        $success = 'Post criado com sucesso!';
        header("Location: ver_post.php?id=$post_id");
        exit;

    } catch(Exception $e) {
        $mysqli->rollback();
        $error = $e->getMessage();

        if(isset($uploadPath) && file_exists($uploadPath)) {
            unlink($uploadPath);
        }
    }
}
?>
