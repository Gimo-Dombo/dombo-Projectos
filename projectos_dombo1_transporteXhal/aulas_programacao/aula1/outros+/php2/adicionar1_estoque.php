<?php
include __DIR__ . '/../php/conexao.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $adicionar = intval($_POST['quantidade1']);
    $tipo = $_POST['tipo1']; // 'unidade' ou 'caixa'
    $itens_por_caixa = isset($_POST['itens_por_caixa1']) ? intval($_POST['itens_por_caixa1']) : 1;

    if ($adicionar <= 0) {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Quantidade inválida']);
        exit;
    }

    // Converte para unidades se for 'caixa'
    if ($tipo === 'caixa' && $itens_por_caixa > 1) {
        $adicionar *= $itens_por_caixa;
    }

    // Busca o produto
    $query = "SELECT nome_produto, quantidade FROM estoque WHERE id = $id";
    $res = mysqli_query($mysqli, $query);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $nome_produto = $row['nome_produto'];
        $quantidade_atual = intval($row['quantidade']);

        // Atualiza a quantidade
        $nova_quantidade = $quantidade_atual + $adicionar;
        $update = "UPDATE estoque SET quantidade = $nova_quantidade WHERE id = $id";

        if (mysqli_query($mysqli, $update)) {
            // Registra no histórico
            $stmt = $mysqli->prepare("INSERT INTO historico_estoque (nome_produto, tipo, quantidade) VALUES (?, 'Adicionado', ?)");
            $stmt->bind_param("si", $nome_produto, $adicionar);
            $stmt->execute();

            echo json_encode(['status' => 'sucesso', 'mensagem' => 'Estoque atualizado com sucesso']);
        } else {
            echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao atualizar o estoque']);
        }
    } else {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Produto não encontrado']);
    }
} else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Requisição inválida']);
}
?>
