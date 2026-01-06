<?php
include __DIR__ . '/../php/conexao.php';

$nome = $_POST['nome_produto'];
$quantidade = $_POST['quantidade'];
$unidade = $_POST['unidade'];
$itens_por_caixa = isset($_POST['itens_por_caixa']) ? $_POST['itens_por_caixa'] : null;
$categoria = $_POST['categoria'];
$alerta = $_POST['alerta_minimo'];

// Verificar se já existe um produto com o mesmo nome
$sql = "SELECT * FROM estoque WHERE nome_produto = '$nome' LIMIT 1";
$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    // Produto existe: atualizar quantidade
    $row = $result->fetch_assoc();
    $nova_quantidade = $row['quantidade'] + $quantidade;

    $sql_update = "UPDATE estoque SET 
                    quantidade = $nova_quantidade,
                    unidade = '$unidade',
                    itens_por_caixa = " . ($itens_por_caixa ? $itens_por_caixa : "NULL") . ",
                    categoria = '$categoria',
                    alerta_minimo = $alerta
                   WHERE nome_produto = '$nome'";
    $mysqli->query($sql_update);
} else {
    // Produto novo: inserir
    $sql_insert = "INSERT INTO estoque (nome_produto, quantidade, unidade, itens_por_caixa, categoria, alerta_minimo)
                   VALUES ('$nome', $quantidade, '$unidade', " . ($itens_por_caixa ? $itens_por_caixa : "NULL") . ", '$categoria', $alerta)";
    $mysqli->query($sql_insert);
}

// REGISTRAR NO HISTÓRICO
$sql_historico = "INSERT INTO historico_estoque (nome_produto, tipo, quantidade)
                  VALUES ('$nome', 'Atualizado', $quantidade)";
$mysqli->query($sql_historico);

header("Location: php2/registar_estoque3.html?sucesso=1");
include __DIR__ . '/registar_estoque2.php';
?>
