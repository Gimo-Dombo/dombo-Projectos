<?php
require 'conexao.php';

header("Content-Type: application/json");

// Validação e sanitização dos dados recebidos
$nome = isset($_POST['nome']) ? $mysqli->real_escape_string(trim($_POST['nome'])) : '';
$descricao = isset($_POST['descricao']) ? $mysqli->real_escape_string(trim($_POST['descricao'])) : '';
$categoria = isset($_POST['categoria']) ? $mysqli->real_escape_string(trim($_POST['categoria'])) : '';

if ($nome === '' || $descricao === '' || $categoria === '') {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ Dados obrigatórios não foram enviados."]);
    exit();
}

// Verifica se a imagem foi enviada corretamente
if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
    $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
    $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoes_permitidas)) {
        echo json_encode(["sucesso" => false, "mensagem" => "❌ Formato de imagem inválido. Apenas JPG, PNG e GIF são permitidos."]);
        exit();
    }

    // Lê o conteúdo binário da imagem
    $imagem_binaria = file_get_contents($_FILES['imagem']['tmp_name']);
    $imagem_binaria = $mysqli->real_escape_string($imagem_binaria);

    // Inserir no banco (campo imagem deve ser BLOB)
    $sql = "INSERT INTO cardapio_bar (nome, descricao, categoria, imagem) 
            VALUES ('$nome', '$descricao', '$categoria', '$imagem_binaria')";

    if ($mysqli->query($sql)) {
        echo json_encode(["sucesso" => true, "mensagem" => "✅ Bebida adicionada com sucesso!"]);
    } else {
        echo json_encode(["sucesso" => false, "mensagem" => "❌ Erro ao adicionar: " . $mysqli->error]);
    }
} else {
    echo json_encode(["sucesso" => false, "mensagem" => "❌ Imagem não enviada corretamente."]);
}

$mysqli->close();
?>