<?php
include __DIR__ . '/../../php/conexao.php'; // Adjusted path to conexao.php

// Verify request method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die(json_encode(['error' => 'Método não permitido. Use POST.']));
}

// Validate required fields
$required_fields = ['usuario_id', 'categoria', 'nome', 'preco', 'descricao', 'id'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field])) {
        http_response_code(400);
        die(json_encode(['error' => "Campo obrigatório faltando: $field"]));
    }
}

// Validate ID
if (!is_numeric($_POST['id'])) {
    http_response_code(400);
    die(json_encode(['error' => 'ID inválido']));
}

// Sanitize input
$id = (int)$_POST['id'];
$usuario_id = (int)$_POST['usuario_id'];
$categoria = mysqli_real_escape_string($mysqli, trim($_POST['categoria']));
$nome = mysqli_real_escape_string($mysqli, trim($_POST['nome']));
$descricao = mysqli_real_escape_string($mysqli, trim($_POST['descricao']));

// Validate and format price
$preco = str_replace(['.', ','], ['', '.'], $_POST['preco']);
if (!is_numeric($preco) || $preco <= 0) {
    http_response_code(400);
    die(json_encode(['error' => 'Preço inválido. Deve ser um número maior que zero.']));
}
$preco = number_format(floatval($preco), 2, '.', '');

// Image processing
$image_updated = false;
$imagem_nome = '';
$old_image_path = '';

if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    // Get current image path first
    $result = mysqli_query($mysqli, "SELECT imagem FROM cardapio_bar WHERE id = $id");
    if ($result && $row = mysqli_fetch_assoc($result)) {
        $old_image_path = 'imagens/' . $row['imagem'];
    }

    // Validate new image
    $imagem_nome = basename($_FILES['imagem']['name']);
    $imagem_temp = $_FILES['imagem']['tmp_name'];
    $caminho_destino = "imagens/" . $imagem_nome;

    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $file_extension = strtolower(pathinfo($imagem_nome, PATHINFO_EXTENSION));

    if (!in_array($file_extension, $allowed_extensions)) {
        http_response_code(400);
        die(json_encode(['error' => 'Formato de imagem inválido. Use JPG, JPEG, PNG, GIF ou WEBP.']));
    }

    if ($_FILES['imagem']['size'] > 3 * 1024 * 1024) { // 3MB max
        http_response_code(400);
        die(json_encode(['error' => 'A imagem deve ter no máximo 3MB.']));
    }

    if (!getimagesize($imagem_temp)) {
        http_response_code(400);
        die(json_encode(['error' => 'O arquivo enviado não é uma imagem válida.']));
    }

    // Create directory if not exists
    if (!is_dir('imagens') && !mkdir('imagens', 0755, true)) {
        http_response_code(500);
        die(json_encode(['error' => 'Falha ao criar diretório de imagens.']));
    }

    if (move_uploaded_file($imagem_temp, $caminho_destino)) {
        $image_updated = true;
    } else {
        http_response_code(500);
        die(json_encode(['error' => 'Falha ao salvar a imagem.']));
    }
}

// Build SQL query
if ($image_updated) {
    $sql = "UPDATE cardapio_bar 
            SET categoria = '$categoria', 
                nome = '$nome', 
                preco = '$preco', 
                descricao = '$descricao', 
                imagem = '$imagem_nome',
                usuario_id = $usuario_id
            WHERE id = $id";
} else {
    $sql = "UPDATE cardapio_bar 
            SET categoria = '$categoria', 
                nome = '$nome', 
                preco = '$preco', 
                descricao = '$descricao',
                usuario_id = $usuario_id
            WHERE id = $id";
}

// Execute query
if (mysqli_query($mysqli, $sql)) {
    // Delete old image if update was successful and image was changed
    if ($image_updated && !empty($old_image_path) && file_exists($old_image_path)) {
        @unlink($old_image_path);
    }
    echo json_encode(['success' => 'Item do bar atualizado com sucesso!']);
} else {
    // Delete new image if database update failed
    if ($image_updated && !empty($caminho_destino) && file_exists($caminho_destino)) {
        @unlink($caminho_destino);
    }
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao atualizar: ' . mysqli_error($mysqli)]);
}

mysqli_close($mysqli);
?>