<?php
include __DIR__ . '/../../php/conexao.php'; // Adjusted path to conexao.php

// Verifica se os dados foram enviados via POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("❌ Requisição inválida. Método não permitido.");
}

// Verifica se todos os campos obrigatórios foram enviados
$camposObrigatorios = ['categoria', 'nome', 'descricao', 'preco', 'imagem'];
foreach ($camposObrigatorios as $campo) {
    if (!isset($_POST[$campo]) && !isset($_FILES[$campo])) {
        die("❌ Erro: O campo '$campo' é obrigatório.");
    }
    if ($campo !== 'imagem' && empty(trim($_POST[$campo]))) {
        die("❌ Erro: O campo '$campo' não pode estar vazio.");
    }
}

// Sanitização dos dados
$categoria = mysqli_real_escape_string($mysqli, trim($_POST['categoria']));
$nome = mysqli_real_escape_string($mysqli, trim($_POST['nome']));
$descricao = mysqli_real_escape_string($mysqli, trim($_POST['descricao']));

// Validação e formatação do preço
$preco = str_replace(['.', ','], ['', '.'], $_POST['preco']);
if (!is_numeric($preco) || $preco <= 0) {
    die("❌ Erro: Preço inválido. Deve ser um número maior que zero.");
}
$preco = number_format(floatval($preco), 2, '.', '');

// Processamento da imagem
$imagem_nome = basename($_FILES['imagem']['name']);
$imagem_temp = $_FILES['imagem']['tmp_name'];
$diretorio_imagens = "imagens/";
$caminho_destino = $diretorio_imagens . $imagem_nome;

// Validações da imagem
$extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$extensao = strtolower(pathinfo($imagem_nome, PATHINFO_EXTENSION));

if (!in_array($extensao, $extensoes_permitidas)) {
    die("❌ Erro: Formato de imagem inválido. Use JPG, JPEG, PNG, GIF ou WEBP.");
}

if ($_FILES['imagem']['size'] > 3 * 1024 * 1024) { // 3MB máximo
    die("❌ Erro: A imagem deve ter no máximo 3MB.");
}

if (!getimagesize($imagem_temp)) {
    die("❌ Erro: O arquivo enviado não é uma imagem válida.");
}

// Cria o diretório se não existir
if (!is_dir($diretorio_imagens) && !mkdir($diretorio_imagens, 0755, true)) {
    die("❌ Erro ao criar diretório de imagens.");
}

// Tenta mover a imagem para o diretório
if (move_uploaded_file($imagem_temp, $caminho_destino)) {
    // Query de inserção
    $sql = "INSERT INTO cardapio_bar (categoria, nome, preco, descricao, imagem) 
            VALUES ('$categoria', '$nome', '$preco', '$descricao', '$imagem_nome')";
    
    if (mysqli_query($mysqli, $sql)) {
        echo "✅ Bebida adicionada com sucesso!";
    } else {
        // Remove a imagem em caso de erro no banco
        @unlink($caminho_destino);
        die("❌ Erro ao inserir no banco: " . mysqli_error($mysqli));
    }
} else {
    die("❌ Erro ao salvar a imagem. Verifique as permissões da pasta.");
}

// Fecha a conexão
mysqli_close($mysqli);
?>