<?php
require 'conexao.php';

header("Content-Type: application/json");

// Validar entrada
$id = isset($_POST['id']) && is_numeric($_POST['id']) ? intval($_POST['id']) : null;
$categoria = isset($_POST['categoria']) ? $mysqli->real_escape_string(trim($_POST['categoria'])) : '';
$nome = isset($_POST['nome']) ? $mysqli->real_escape_string(trim($_POST['nome'])) : '';
$descricao = isset($_POST['descricao']) ? $mysqli->real_escape_string(trim($_POST['descricao'])) : '';

if ($id === null) {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ ID inválido ou não informado."]);
    exit();
}

// Tratamento de imagem
$imagemCampo = "";
if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
    $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoes_permitidas)) {
        echo json_encode(["sucesso" => false, "mensagem" => "❌ Formato de imagem inválido. Apenas JPG, PNG e GIF são permitidos."]);
        exit();
    }

    // Criar diretório se não existir
    $pasta_uploads = "uploads/";
    if (!file_exists($pasta_uploads)) {
        mkdir($pasta_uploads, 0777, true);
    }

    $nome_imagem = uniqid("prato_") . "." . $extensao;
    $caminho = $pasta_uploads . $nome_imagem;

    if (!move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho)) {
        echo json_encode(["sucesso" => false, "mensagem" => "❌ Falha ao mover a imagem para a pasta destino."]);
        exit();
    }

    $imagemCampo = ", imagem = '$nome_imagem'";
}

// Atualiza o banco de dados
$sql = "UPDATE cardapio_dia SET nome = '$nome', descricao = '$descricao', categoria = '$categoria' $imagemCampo WHERE id = '$id'";

if ($mysqli->query($sql)) {
    echo json_encode(["sucesso" => true, "mensagem" => "✅ Prato atualizado com sucesso!"]);
} else {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ Erro ao atualizar prato: " . $mysqli->error]);
}

$mysqli->close();
?>