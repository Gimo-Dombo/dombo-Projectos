<?php
include __DIR__ . '/../php/conexao.php';

$id = (int)$_POST['id'];

if (!$id) {
    echo "ID inválido!";
    exit;
}

$sql = "DELETE FROM estoque WHERE id = $id";

if (mysqli_query($mysqli, $sql)) {
    echo "Produto removido com sucesso!";
} else {
    echo "Erro ao remover: " . mysqli_error($mysqli);
}
?>
