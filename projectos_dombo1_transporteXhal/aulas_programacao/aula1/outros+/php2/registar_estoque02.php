<?php
include __DIR__ . '/../php/conexao.php';

$nome_produto = trim($_POST['nome_produto']);
$quantidade = (int) $_POST['quantidade'];
$unidade = $_POST['unidade'];
$itens_por_caixa = isset($_POST['itens_por_caixa']) ? (int) $_POST['itens_por_caixa'] : 0;
$categoria = $_POST['categoria'];
$alerta_minimo = (int) $_POST['alerta_minimo'];

// Verifica se o produto já existe (mesmo nome e unidade)
$sql_verificar = "SELECT id, quantidade FROM estoque WHERE nome_produto = '$nome_produto' AND unidade = '$unidade'";
$resultado = mysqli_query($mysqli, $sql_verificar);

if (mysqli_num_rows($resultado) > 0) {
    // Produto existe — somar quantidade
    $linha = mysqli_fetch_assoc($resultado);
    $novo_total = $linha['quantidade'] + $quantidade;
    $id_existente = $linha['id'];

    $sql_update = "UPDATE estoque 
                   SET quantidade = '$novo_total', 
                       itens_por_caixa = '$itens_por_caixa', 
                       categoria = '$categoria', 
                       alerta_minimo = '$alerta_minimo' 
                   WHERE id = '$id_existente'";

    if (mysqli_query($mysqli, $sql_update)) {
        echo "<script>alert('Produto já existia. Quantidade atualizada com sucesso.'); window.location.href='estoque.html';</script>";
    } else {
        echo "Erro ao atualizar: " . mysqli_error($mysqli);
    }

} else {
    // Produto não existe — inserir novo
    $sql_inserir = "INSERT INTO estoque (nome_produto, quantidade, unidade, itens_por_caixa, categoria, alerta_minimo) 
                    VALUES ('$nome_produto', '$quantidade', '$unidade', '$itens_por_caixa', '$categoria', '$alerta_minimo')";

    if (mysqli_query($mysqli, $sql_inserir)) {
        echo "<script>alert('Produto registrado com sucesso.'); window.location.href='estoque.html';</script>";
    } else {
        echo "Erro ao registrar: " . mysqli_error($mysqli);
    }
}
?>
