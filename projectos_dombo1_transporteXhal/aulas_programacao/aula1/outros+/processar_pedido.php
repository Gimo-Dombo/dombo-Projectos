<?php
require 'php/conexao.php';

// Verificar se os campos obrigatórios foram enviados
if (!isset($_POST['mesa'], $_POST['funcionario'])) {
    echo "Erro: Dados incompletos!";
    exit();
}

$mesa = $mysqli->real_escape_string($_POST['mesa']);
$funcionario = $mysqli->real_escape_string($_POST['funcionario']);
$bebida = isset($_POST['bebida']) ? $mysqli->real_escape_string($_POST['bebida']) : null;

// Registrar o pedido
$sql_pedido = "INSERT INTO pedidos (mesa, funcionario, bebida, data_pedido) 
               VALUES ('$mesa', '$funcionario', '$bebida', NOW())";
if (!$mysqli->query($sql_pedido)) {
    die("Erro ao inserir pedido: " . $mysqli->error);
}
$pedido_id = $mysqli->insert_id;

// Registrar os itens do pedido (pratos e bebidas)
foreach ($_POST as $key => $value) {
    if (strpos($key, 'quantidade_') === 0 && is_numeric($value) && $value > 0) {
        $id_item = (int)str_replace('quantidade_', '', $key);

        $sql_item = "SELECT * FROM cardapio_dia WHERE id = $id_item";
        $result_item = $mysqli->query($sql_item);
        if ($result_item && $item = $result_item->fetch_assoc()) {
            $preco_total = $item['preco'] * $value;

            $sql_item_pedido = "INSERT INTO itens_pedido (pedido_id, item_id, quantidade, preco_total) 
                                VALUES ('$pedido_id', '$id_item', '$value', '$preco_total')";
            $mysqli->query($sql_item_pedido);
        }
    }

    if (strpos($key, 'quantidade_bar_') === 0 && is_numeric($value) && $value > 0) {
        $id_item_bar = (int)str_replace('quantidade_bar_', '', $key);

        $sql_item_bar = "SELECT * FROM cardapio_bar WHERE id = $id_item_bar";
        $result_item_bar = $mysqli->query($sql_item_bar);
        if ($result_item_bar && $item_bar = $result_item_bar->fetch_assoc()) {
            $preco_total_bar = $item_bar['preco'] * $value;

            $sql_item_pedido_bar = "INSERT INTO itens_pedido (pedido_id, item_id, quantidade, preco_total) 
                                    VALUES ('$pedido_id', '$id_item_bar', '$value', '$preco_total_bar')";
            $mysqli->query($sql_item_pedido_bar);
        }
    }
}

// Redirecionar após o sucesso
header("Location: ../cardapio.php?success=1");
exit();
?>

