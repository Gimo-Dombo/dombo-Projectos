<?php
include __DIR__ . '/../php/conexao.php';

$nome = $_POST['nome_produto'];
$quantidade = (int) $_POST['quantidade'];
$unidade = $_POST['unidade'];
$alerta_minimo = (int) $_POST['alerta_minimo'];
$categoria = $_POST['categoria'];
$itens_por_caixa = isset($_POST['itens_por_caixa']) ? (int) $_POST['itens_por_caixa'] : 1;

if ($unidade === 'caixa' && $itens_por_caixa <= 0) {
    echo "Itens por caixa inválido!";
    exit;
}

$quantidade_real = $unidade === 'caixa' ? $quantidade * $itens_por_caixa : $quantidade;

$sql = "INSERT INTO estoque (nome_produto, quantidade, unidade, alerta_minimo, itens_por_caixa, categoria) 
        VALUES ('$nome', $quantidade_real, '$unidade', $alerta_minimo, $itens_por_caixa, '$categoria')";

if (mysqli_query($mysqli, $sql)) {
    echo "Produto registrado com sucesso!";
} else {
    echo "Erro: " . mysqli_error($mysqli);
}

// Supondo que $nome, $quantidade sejam os dados inseridos no estoque
$sql_historico = "INSERT INTO historico_estoque (nome_produto, tipo, quantidade) 
                  VALUES ('$nome', 'Atualizado', $quantidade)";
$mysqli->query($sql_historico);
// Fechar a conexão
// $mysqli->close();
// Redirecionar para a página de estoque
//header("Location: ../estoque.php");
exit;
// } else {
//     echo json_encode(["status" => "erro", "mensagem" => "Erro ao atualizar estoque: " . mysqli_error($mysqli)]);
// }
// }
// mysqli_close($mysqli);
// ?>
// $mysqli->close();


?>
