<?php
require 'conexao.php';

// Verificações seguras
$nome = isset($_POST['nome']) ? $mysqli->real_escape_string($_POST['nome']) : '';
$descricao = isset($_POST['descricao']) ? $mysqli->real_escape_string($_POST['descricao']) : '';
$categoria = isset($_POST['categoria']) ? $mysqli->real_escape_string($_POST['categoria']) : '';

if ($nome === '' || $descricao === '' || $categoria === '') {
    echo "❌ Dados obrigatórios não foram enviados.";
    exit;
}

if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
    $imagem_binaria = file_get_contents($_FILES['imagem']['tmp_name']);
    $imagem_binaria = $mysqli->real_escape_string($imagem_binaria);

    $sql = "INSERT INTO cardapio_dia (nome, descricao, categoria, imagem)
            VALUES ('$nome', '$descricao', '$categoria', '$imagem_binaria')";

    if ($mysqli->query($sql)) {
        echo "✅ Prato adicionado com sucesso!";
    } else {
        echo "❌ Erro ao adicionar prato: " . $mysqli->error;
    }
} else {
    echo "❌ Imagem não enviada corretamente.";
}

$mysqli->close();
?>
