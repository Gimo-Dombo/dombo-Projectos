<?php
include __DIR__ . '/../../php/conexao.php'; // Adjusted path to conexao.php

// Verifica se a requisição é POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("❌ Requisição inválida. Método não permitido.");
}

// Verifica campos obrigatórios
if (!isset($_POST['id'], $_POST['categoria'], $_POST['nome'], $_POST['preco'], $_POST['descricao'])) {
    die("❌ Erro: Todos os campos são obrigatórios.");
}

// Sanitização dos dados
$id = intval($_POST['id']);
$categoria = mysqli_real_escape_string($mysqli, trim($_POST['categoria']));
$nome = mysqli_real_escape_string($mysqli, trim($_POST['nome']));
$descricao = mysqli_real_escape_string($mysqli, trim($_POST['descricao']));

// Validação do preço
$preco = str_replace(['.', ','], ['', '.'], $_POST['preco']);
if (!is_numeric($preco) || $preco <= 0) {
    die("❌ Erro: Preço inválido. Deve ser um número maior que zero.");
}
$preco = number_format(floatval($preco), 2, '.', '');

// Processamento da imagem (se enviada)
$nova_imagem = false;
$imagem_nome = '';

if (!empty($_FILES['imagem']['name'])) {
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

    // Cria diretório se não existir
    if (!is_dir($diretorio_imagens) && !mkdir($diretorio_imagens, 0755, true)) {
        die("❌ Erro ao criar diretório de imagens.");
    }

    if (move_uploaded_file($imagem_temp, $caminho_destino)) {
        $nova_imagem = true;
    } else {
        die("❌ Erro ao salvar a imagem. Verifique as permissões da pasta.");
    }
}

// Consulta para obter a imagem atual (para deletar depois se necessário)
$sql_imagem_atual = "SELECT imagem FROM cardapio_dia WHERE id = $id";
$resultado = mysqli_query($mysqli, $sql_imagem_atual);
$imagem_atual = '';

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $dados = mysqli_fetch_assoc($resultado);
    $imagem_atual = $dados['imagem'];
}

// Monta a query de atualização
if ($nova_imagem) {
    $sql = "UPDATE cardapio_dia 
            SET categoria = '$categoria', 
                nome = '$nome', 
                preco = '$preco', 
                descricao = '$descricao', 
                imagem = '$imagem_nome' 
            WHERE id = $id";
} else {
    $sql = "UPDATE cardapio_dia 
            SET categoria = '$categoria', 
                nome = '$nome', 
                preco = '$preco', 
                descricao = '$descricao' 
            WHERE id = $id";
}

// Executa a atualização
if (mysqli_query($mysqli, $sql)) {
    // Remove a imagem antiga se foi feita atualização de imagem
    if ($nova_imagem && !empty($imagem_atual) && file_exists("imagens/" . $imagem_atual)) {
        @unlink("imagens/" . $imagem_atual);
    }
    echo "✅ Prato atualizado com sucesso!";
} else {
    // Remove a nova imagem em caso de erro no banco
    if ($nova_imagem && file_exists($caminho_destino)) {
        @unlink($caminho_destino);
    }
    die("❌ Erro ao atualizar: " . mysqli_error($mysqli));
}

// Fecha a conexão
mysqli_close($mysqli);
?>