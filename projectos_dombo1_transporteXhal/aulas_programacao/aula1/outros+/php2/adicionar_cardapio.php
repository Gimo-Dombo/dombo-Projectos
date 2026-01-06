<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to

$nome = $_POST['nome'];
$categoria = $_POST['categoria'];
$preco = $_POST['preco'];

$imagem = $_FILES['imagem']['name'];
$caminho = "imagens/" . basename($imagem);

if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho)) {
    $mysqli->query("INSERT INTO cardapio_dia (nome, categoria, preco, imagem) 
        VALUES ('$nome', '$categoria', '$preco', '$imagem')");
    echo "Prato adicionado com sucesso!";
} else {
    echo "Erro ao fazer upload da imagem.";
}
?>
