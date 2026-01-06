<?php
include __DIR__ . '/../../php/conexao.php'; // Adjusted path to conexao.php

// Verifica se os campos obrigatórios foram enviados
if (!isset($_POST['categoria'], $_POST['nome'], $_POST['descricao'], $_POST['preco'], $_FILES['imagem'])) {
    die("❌ Erro: Todos os campos são obrigatórios.");
}

// Sanitiza os dados
$categoria = mysqli_real_escape_string($mysqli, trim($_POST['categoria']));
$nome = mysqli_real_escape_string($mysqli, trim($_POST['nome']));
$descricao = mysqli_real_escape_string($mysqli, trim($_POST['descricao']));

// Validação do preço
$preco = str_replace(',', '.', $_POST['preco']); // Substitui vírgula por ponto se necessário
if (!is_numeric($preco) || $preco <= 0) {
    die("❌ Erro: Preço inválido. Deve ser um número maior que zero.");
}
$preco = floatval($preco);

// Processamento da imagem
$imagem_nome = basename($_FILES['imagem']['name']);
$imagem_temp = $_FILES['imagem']['tmp_name'];
$diretorio_imagens = "imagens/";
$caminho_destino = $diretorio_imagens . $imagem_nome;

// Validações da imagem
$extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
$extensao = strtolower(pathinfo($imagem_nome, PATHINFO_EXTENSION));

if (!in_array($extensao, $extensoes_permitidas)) {
    die("❌ Erro: Apenas imagens JPG, JPEG, PNG e GIF são permitidas.");
}

if ($_FILES['imagem']['size'] > 2 * 1024 * 1024) { // 2MB máximo
    die("❌ Erro: A imagem deve ter no máximo 2MB.");
}

// Verifica/Cria diretório
if (!is_dir($diretorio_imagens) && !mkdir($diretorio_imagens, 0755, true)) {
    die("❌ Erro ao criar diretório de imagens.");
}

// Move a imagem para o diretório
if (move_uploaded_file($imagem_temp, $caminho_destino)) {
    // Insere no banco de dados
    $sql = "INSERT INTO cardapio_dia (categoria, nome, preco, descricao, imagem) 
            VALUES ('$categoria', '$nome', $preco, '$descricao', '$imagem_nome')";
    
    if (mysqli_query($mysqli, $sql)) {
        echo "✅ Prato adicionado com sucesso!";
    } else {
        // Remove a imagem se houve erro no banco
        @unlink($caminho_destino);
        die("❌ Erro ao inserir no banco: " . mysqli_error($mysqli));
    }
} else {
    die("❌ Erro ao salvar a imagem. Verifique permissões da pasta.");
}

// Fecha a conexão (opcional, pois o PHP fecha automaticamente no fim do script)
mysqli_close($mysqli);
?>