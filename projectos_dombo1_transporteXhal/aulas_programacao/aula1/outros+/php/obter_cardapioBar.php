<?php
include 'conexao.php';

$dados = array();
$sql = "SELECT id, categoria, preco, nome, descricao, imagem FROM cardapio_bar";
$result = mysqli_query($mysqli, $sql);

while ($row = mysqli_fetch_assoc($result)) {
   // $row['imagem'] = base64_encode($row['imagem']); // Codifica a imagem binária para base64
    $imagem_base64 = base64_encode($row['imagem']);
    $dados[] = $row;
}

echo json_encode($dados);
?>

