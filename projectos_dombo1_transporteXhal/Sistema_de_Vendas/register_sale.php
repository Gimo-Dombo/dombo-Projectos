<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produto_id = isset($_POST['produto_id']) ? intval($_POST['produto_id']) : 0;
    $quantidade = isset($_POST['quantidade']) ? intval($_POST['quantidade']) : 0;
    $usuario_id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : 0;

    if ($produto_id <= 0 || $quantidade <= 0 || $usuario_id <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Dados inválidos']);
        exit;
    }

    // Verificar se o produto existe e tem quantidade suficiente
    $sql = "SELECT preco, quantidade FROM produtos WHERE id = '$produto_id'";
    $result = $conn->query($sql);
    $produto = $result->fetch_assoc();

    if (!$produto) {
        echo json_encode(['status' => 'error', 'message' => 'Produto não encontrado']);
        exit;
    }

    if ($produto['quantidade'] < $quantidade) {
        echo json_encode(['status' => 'error', 'message' => 'Quantidade insuficiente']);
        exit;
    }

    $preco_total = $produto['preco'] * $quantidade;
    $nova_quantidade = $produto['quantidade'] - $quantidade;

    // Iniciar transação manualmente
    $conn->begin_transaction();

    // Registrar venda
    $sql = "INSERT INTO vendas (produto_id, quantidade, preco_total, usuario_id) 
            VALUES ('$produto_id', '$quantidade', '$preco_total', '$usuario_id')";
    
    if ($conn->query($sql) === TRUE) {
        // Atualizar quantidade do produto
        $sql_update = "UPDATE produtos SET quantidade = '$nova_quantidade' WHERE id = '$produto_id'";
        if ($conn->query($sql_update) === TRUE) {
            // Registrar auditoria
            $acao = "Venda registrada - Produto ID: $produto_id, Quantidade: $quantidade";
            $sql_auditoria = "INSERT INTO auditoria (acao, usuario_id) VALUES ('$acao', '$usuario_id')";
            $conn->query($sql_auditoria);

            // Commit da transação
            $conn->commit();

            echo json_encode(['status' => 'success', 'message' => 'Venda registrada com sucesso']);
        } else {
            $conn->rollback();
            echo json_encode(['status' => 'error', 'message' => 'Erro ao atualizar quantidade do produto']);
        }
    } else {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => 'Erro ao registrar venda']);
    }
}
?>

