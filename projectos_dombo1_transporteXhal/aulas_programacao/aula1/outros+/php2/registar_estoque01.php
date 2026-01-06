<?php
include __DIR__ . '/../php/conexao.php';

$nome = $_POST['nome_produto'];
$quantidade = intval($_POST['quantidade']);
$unidade = $_POST['unidade'];
$itens_por_caixa = isset($_POST['itens_por_caixa']) ? intval($_POST['itens_por_caixa']) : 0;
$categoria = $_POST['categoria'];
$alerta = intval($_POST['alerta_minimo']);

// Verifica se o produto já existe
$sql_verifica = "SELECT * FROM estoque WHERE nome_produto = '$nome'";
$result = mysqli_query($mysqli, $sql_verifica);

if (mysqli_num_rows($result) > 0) {
    // Produto já existe, atualizar
    $dados = mysqli_fetch_assoc($result);
    $nova_quantidade = $dados['quantidade'] + $quantidade;

    $sql_update = "UPDATE estoque SET 
        quantidade = $nova_quantidade,
        unidade = '$unidade',
        itens_por_caixa = $itens_por_caixa,
        categoria = '$categoria',
        alerta_minimo = $alerta
        WHERE nome_produto = '$nome'";
    mysqli_query($mysqli, $sql_update);
} else {
    // Novo produto
    $sql_inserir = "INSERT INTO estoque (nome_produto, quantidade, unidade, itens_por_caixa, categoria, alerta_minimo)
                    VALUES ('$nome', $quantidade, '$unidade', $itens_por_caixa, '$categoria', $alerta)";
    mysqli_query($con, $sql_inserir);
}

mysqli_close($mysqli);
header('Location: estoque.html');
exit;
?>
