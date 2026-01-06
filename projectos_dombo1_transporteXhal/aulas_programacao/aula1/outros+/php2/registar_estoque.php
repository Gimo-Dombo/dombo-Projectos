<?php
include __DIR__ . '/../php/conexao.php';

$nome_produto = trim($_POST['nome_produto']);
$quantidade = (int)$_POST['quantidade'];
$unidade = $_POST['unidade'];
$alerta_minimo = (int)$_POST['alerta_minimo'];

if (!$nome_produto || !$quantidade || !$unidade || $alerta_minimo < 0) {
    echo "Preencha todos os campos corretamente.";
    exit;
}

$sql = "INSERT INTO estoque (nome_produto, quantidade, unidade, alerta_minimo) 
        VALUES ('$nome_produto', $quantidade, '$unidade', $alerta_minimo)";

if (mysqli_query($mysqli, $sql)) {
    echo "Produto registrado com sucesso!";
} else {
    echo "Erro ao registrar: " . mysqli_error($mysqli);
}
?>
