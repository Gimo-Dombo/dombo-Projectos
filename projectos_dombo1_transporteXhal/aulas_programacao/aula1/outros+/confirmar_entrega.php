<?php
session_start();
include 'php/conexao.php';

// Verifica se o usuário está autenticado e tem o cargo correto
if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] != 'funcionario-balcao') {
    echo "Acesso negado.";
    exit;
}

if (isset($_POST['id'])) {
    $pedidoId = (int)$_POST['id'];

    // Verifica se o pedido existe e se está confirmado
    $res = $mysqli->prepare("SELECT * FROM pedidos WHERE id = ? AND status = 'confirmado'");
    $res->bind_param("i", $pedidoId);
    $res->execute();
    $pedido = $res->get_result()->fetch_assoc();

    if ($pedido) {
        // Atualiza o status do pedido para "entregue"
        $update = $mysqli->prepare("UPDATE pedidos SET status = 'entregue', funcionario_balcao_id = ? WHERE id = ?");
        $update->bind_param("ii", $_SESSION['usuario_id'], $pedidoId);

        if ($update->execute()) {
            echo "Pedido #$pedidoId confirmado como entregue.";
        } else {
            echo "Erro ao confirmar a entrega. Tente novamente.";
        }
    } else {
        echo "Pedido não encontrado ou já foi entregue.";
    }
} else {
    echo "ID do pedido não fornecido.";
}
?>
