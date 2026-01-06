<?php
include __DIR__ . '/../php/conexao.php';

$nome = $_POST['nome_produto'];
$quantidade = (int) $_POST['quantidade'];
$unidade = $_POST['unidade'];
$alerta_minimo = (int) $_POST['alerta_minimo'];
$itens_por_caixa = isset($_POST['itens_por_caixa']) ? (int) $_POST['itens_por_caixa'] : 1;

if ($unidade === 'caixa' && $itens_por_caixa <= 0) {
    echo "Itens por caixa inválido!";
    exit;
}

// Se for caixa, calcular o total real de unidades no estoque
$quantidade_real = $unidade === 'caixa' ? $quantidade * $itens_por_caixa : $quantidade;

$sql = "INSERT INTO estoque (nome_produto, quantidade, unidade, alerta_minimo, itens_por_caixa) 
        VALUES ('$nome', $quantidade_real, '$unidade', $alerta_minimo, $itens_por_caixa)";

if (mysqli_query($mysqli, $sql)) {
    echo "Produto registrado com sucesso!";
} else {
    echo "Erro: " . mysqli_error($mysqli);
}
?>
