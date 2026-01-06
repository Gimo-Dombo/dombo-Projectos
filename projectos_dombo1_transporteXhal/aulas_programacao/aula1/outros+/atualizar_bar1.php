<?php
include 'php/conexao.php';

// Verificar se o ID foi enviado corretamente
if (!isset($_POST['id']) || empty($_POST['id'])) {
    die("Erro: ID não informado.");
}

// Escapar e validar dados
$id = intval($_POST['id']);
$categoria = mysqli_real_escape_string($mysqli, $_POST['categoria'] ?? '');
$nome = mysqli_real_escape_string($mysqli, $_POST['nome'] ?? '');
$descricao = mysqli_real_escape_string($mysqli, $_POST['descricao'] ?? '');

$imagem_sql = "";

// Verificar se foi enviada uma nova imagem
if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
    $img_dados = addslashes(file_get_contents($_FILES['imagem']['tmp_name']));
    $imagem_sql = ", imagem = '$img_dados'";
}

// Construir a query de atualização
$sql = "UPDATE cardapio_bar SET categoria = '$categoria', nome = '$nome', descricao = '$descricao' $imagem_sql WHERE id = $id";

// Executar a query
if (mysqli_query($mysqli, $sql)) {
    echo "Item do bar atualizado com sucesso!";
} else {
    echo "Erro ao atualizar: " . mysqli_error($mysqli);
}
?>
