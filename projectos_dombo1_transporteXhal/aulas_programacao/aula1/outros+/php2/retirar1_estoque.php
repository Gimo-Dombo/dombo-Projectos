<?php
include __DIR__ . '/../php/conexao.php'; // substitua pelo caminho correto se necessário

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $retirar = intval($_POST['quantidade']);
    $tipo_retirada = $_POST['tipo']; // 'unidade' ou 'caixa'
    $itens_por_caixa = isset($_POST['itens_por_caixa']) ? intval($_POST['itens_por_caixa']) : 1;

    if ($tipo_retirada === 'caixa' && $itens_por_caixa > 1) {
        $retirar *= $itens_por_caixa;
    }

    // Verifica a quantidade disponível
    $query = "SELECT quantidade FROM estoque WHERE id = $id";
    $res = mysqli_query($mysqli, $query);
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $quantidade_atual = intval($row['quantidade']);

        if ($retirar <= 0) {
            echo json_encode(['status' => 'erro', 'mensagem' => 'Quantidade inválida']);
        } elseif ($quantidade_atual >= $retirar) {
            // Atualiza o estoque
            $nova_quantidade = $quantidade_atual - $retirar;
            $update = "UPDATE estoque SET quantidade = $nova_quantidade WHERE id = $id";
            if (mysqli_query($mysqli, $update)) {
                echo json_encode(['status' => 'sucesso']);
            } else {
                echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao atualizar o estoque']);
            }
        } else {
            echo json_encode(['status' => 'erro', 'mensagem' => 'Estoque insuficiente']);
        }
    } else {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Produto não encontrado']);
    }
} else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Requisição inválida']);
}

// Supondo que $nome_produto e $quantidade_retirada já estão definidos
$sql_historico = "INSERT INTO historico_estoque (nome_produto, tipo, quantidade) 
                  VALUES ('$nome_produto', 'Retirado', $quantidade_retirada)";
$mysqli->query($sql_historico);


?>
