<?php
include __DIR__ . '/../../php/conexao.php'; 

// Sanitiza e valida os dados
$categoria = mysqli_real_escape_string($mysqli, $_POST['categoria']);
$nome = mysqli_real_escape_string($mysqli, $_POST['nome']);
$descricao = mysqli_real_escape_string($mysqli, $_POST['descricao']);

// Validação do preço
if (isset($_POST['preco']) && is_numeric($_POST['preco'])) {
    $preco = floatval($_POST['preco']);
} else {
    echo "Erro: Preço inválido. Por favor, insira um número.";
    exit;
}

// Upload da imagem
$imagem_nome = $_FILES['imagem']['name'];
$imagem_temp = $_FILES['imagem']['tmp_name'];
$caminho_destino = "imagens/" . basename($imagem_nome);

// Verifica se diretório existe
if (!is_dir("imagens")) {
    mkdir("imagens", 0755, true);
}

if (move_uploaded_file($imagem_temp, $caminho_destino)) {
    $sql = "INSERT INTO cardapio_dia (categoria, nome, preco, descricao, imagem) 
            VALUES ('$categoria', '$nome', '$preco', '$descricao', '$imagem_nome')";

    if (mysqli_query($mysqli, $sql)) {
        echo "✅ Prato adicionado com sucesso!";
    } else {
        echo "❌ Erro ao inserir no banco: " . mysqli_error($mysqli);
    }
} else {
    echo "❌ Erro ao salvar a imagem. Verifique permissões da pasta.";
}
?>
