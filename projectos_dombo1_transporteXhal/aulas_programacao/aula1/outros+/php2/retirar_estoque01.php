<?php
include __DIR__ . '/../php/conexao.php';

$id = $_POST['id'];
$quantidade = intval($_POST['quantidade']);
$tipo = $_POST['tipo'];
$itens_por_caixa = isset($_POST['itens_por_caixa']) ? intval($_POST['itens_por_caixa']) : 1;

$sql = "SELECT * FROM estoque WHERE id = $id";
$result = mysqli_query($mysqli, $sql);

if (mysqli_num_rows($result) == 1) {
    $produto = mysqli_fetch_assoc($result);

    $qtd_atual = intval($produto['quantidade']);
    $retirar = $tipo === 'caixa' ? $quantidade * $produto['itens_por_caixa'] : $quantidade;

    if ($qtd_atual >= $retirar) {
        $nova_quantidade = $qtd_atual - $retirar;
        $update = "UPDATE estoque SET quantidade = $nova_quantidade WHERE id = $id";
        mysqli_query($mysqli, $update);

        echo json_encode(["status" => "sucesso"]);
    } else {
        echo json_encode(["status" => "erro", "mensagem" => "Quantidade insuficiente no estoque."]);
    }
} else {
    echo json_encode(["status" => "erro", "mensagem" => "Produto não encontrado."]);
}

// Supondo que $nome_produto e $quantidade_retirada já estão definidos
$sql_historico = "INSERT INTO historico_estoque (nome_produto, tipo, quantidade) 
                  VALUES ('$nome_produto', 'Retirado', $quantidade_retirada)";
$mysqli->query($sql_historico);


mysqli_close($mysqli);
?>
