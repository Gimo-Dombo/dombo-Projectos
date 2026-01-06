<?php
session_start();
include __DIR__ . '/../php/conexao.php'; // Caminho correto para conexão

if (!isset($_SESSION['usuario_id'])) {
    die("Acesso negado.");
}

$id_usuario = $_SESSION['usuario_id'];
$nome = $_SESSION['nome'] ?? 'Usuário';
$titulo = isset($_POST['titulo']) ? trim($_POST['titulo']) : '';
$mensagem = isset($_POST['mensagem']) ? trim($_POST['mensagem']) : '';
$data_post = date("Y-m-d H:i:s");

$pasta_destino = "uploads/";
$arquivo_nome = null;
$tipo_arquivo = null;

// Se houver mídia enviada
if (!empty($_FILES['media']['name'])) {
    $arquivo = $_FILES['media'];
    $nome_temp = $arquivo['tmp_name'];
    $nome_original = basename($arquivo['name']);
    $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));
    $tamanho = $arquivo['size'];

    $permitidos = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'webm', 'ogg'];
    if (!in_array($extensao, $permitidos)) {
        die("Formato de arquivo não permitido.");
    }

    if ($tamanho > 20 * 1024 * 1024) {
        die("Arquivo muito grande (máx. 20MB).");
    }

    $novo_nome = uniqid('post_') . '.' . $extensao;

    if (move_uploaded_file($nome_temp, $pasta_destino . $novo_nome)) {
        $arquivo_nome = $mysqli->real_escape_string($novo_nome);
        $tipo_arquivo = in_array($extensao, ['mp4', 'webm', 'ogg']) ? 'video' : 'imagem';
    } else {
        die("Erro ao enviar o arquivo.");
    }
}

// Escapa as strings
$titulo = $mysqli->real_escape_string($titulo);
$mensagem = $mysqli->real_escape_string($mensagem);
$nome = $mysqli->real_escape_string($nome);
$tipo_arquivo = $tipo_arquivo ? $mysqli->real_escape_string($tipo_arquivo) : null;

// Corrige valores nulos
$arquivo_nome = $arquivo_nome ? "'$arquivo_nome'" : "NULL";
$tipo_arquivo = $tipo_arquivo ? "'$tipo_arquivo'" : "NULL";

// Insere no banco de dados
$sql = "INSERT INTO posts (usuario_id, nome, titulo, mensagem, midia, tipo_media, data_postagem)
        VALUES ('$id_usuario', '$nome', '$titulo', '$mensagem', $arquivo_nome, $tipo_arquivo, '$data_post')";

if ($mysqli->query($sql)) {
    echo "<script>alert('Publicação salva com sucesso!'); window.location.href='criar_post.php';</script>";
} else {
    echo "Erro ao salvar a publicação: " . $mysqli->error;
}
?>
