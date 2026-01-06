<?php
include __DIR__ . '/../php/conexao.php';

$id = (int)$_POST['id'];
$nome_produto = trim($_POST['nome_produto']);
$quantidade = (int)$_POST['quantidade'];
$unidade = $_POST['unidade'];
$alerta_minimo = (int)$_POST['alerta_minimo'];

if (!$id || !$nome_produto || !$quantidade || !$unidade || $alerta_minimo < 0) {
    echo "Preencha todos os campos corretamente.";
    exit;
}

$sql = "UPDATE estoque SET 
            nome_produto = '$nome_produto',
            quantidade = $quantidade,
            unidade = '$unidade',
            alerta_minimo = $alerta_minimo 
        WHERE id = $id";

if (mysqli_query($mysqli, $sql)) {
    echo "Produto atualizado com sucesso!";
} else {
    echo "Erro ao atualizar: " . mysqli_error($mysqli);
}
?>
