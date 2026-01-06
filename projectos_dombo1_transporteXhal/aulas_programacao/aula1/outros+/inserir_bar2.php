<?php
include 'php/conexao.php';

$categoria = $_POST['categoria'];
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];

if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
    $imagem = addslashes(file_get_contents($_FILES['imagem']['tmp_name']));
} else {
    echo "Erro ao carregar imagem.";
    exit;
}

$sql = "INSERT INTO cardapio_bar (categoria, nome, descricao, imagem) VALUES ('$categoria', '$nome', '$descricao', '$imagem')";

if (mysqli_query($mysqli, $sql)) {
    echo "Cardápio do bar inserido com sucesso!";
} else {
    echo "Erro: " . mysqli_error($mysqli);
}
?>
