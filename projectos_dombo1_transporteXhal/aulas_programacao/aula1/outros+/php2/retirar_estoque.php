<?php
include __DIR__ . '/../php/conexao.php';

$id = (int)$_POST['id'];
$quantidade = (int)$_POST['quantidade'];

if ($id <= 0 || $quantidade <= 0) {
    echo "Dados inválidos!";
    exit;
}

$sqlAtual = "SELECT quantidade FROM estoque WHERE id = $id";
$result = mysqli_query($mysqli, $sqlAtual);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "Produto não encontrado!";
    exit;
}

$novaQuantidade = $row['quantidade'] - $quantidade;

if ($novaQuantidade < 0) {
    echo "Quantidade insuficiente em estoque!";
    exit;
}

$sqlUpdate = "UPDATE estoque SET quantidade = $novaQuantidade WHERE id = $id";
if (mysqli_query($mysqli, $sqlUpdate)) {
    echo "Produto retirado com sucesso!";
} else {
    echo "Erro ao atualizar estoque: " . mysqli_error($mysqli);
}
?>
