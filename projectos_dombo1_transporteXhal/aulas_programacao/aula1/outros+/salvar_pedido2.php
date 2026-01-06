<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['funcionario-interacao', 'funcionario-balcao']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Verificando e escapando os dados
    $mesa_nome = isset($_POST['mesa_nome']) ? $mysqli->real_escape_string($_POST['mesa_nome']) : '';
    $mesa_numero = isset($_POST['mesa_numero']) ? $mysqli->real_escape_string($_POST['mesa_numero']) : '';
    $prato = isset($_POST['prato']) ? $mysqli->real_escape_string($_POST['prato']) : '';
    $bebida = isset($_POST['bebida']) ? $mysqli->real_escape_string($_POST['bebida']) : '';
    $preco = isset($_POST['preco']) ? $mysqli->real_escape_string($_POST['preco']) : '';
    $quantidade = isset($_POST['quantidade']) && is_numeric($_POST['quantidade']) ? (int)$_POST['quantidade'] : 1; // Padrão 1

    // Obtendo o id da mesa e do funcionário
    $id_mesa = isset($_POST['id_mesa']) && is_numeric($_POST['id_mesa']) ? (int)$_POST['id_mesa'] : 'NULL';
    $id_funcionario = isset($_SESSION['id_funcionario']) ? (int)$_SESSION['id_funcionario'] : 0;

    // Obter data e hora do pedido
    $data_pedido = date("Y-m-d H:i:s");

    // Validação obrigatória (por segurança)
    if ($id_mesa === 'NULL') {
        echo "Erro: Mesa não selecionada.";
        exit;
    }
    if (empty($prato) && empty($bebida)) {
        echo "Erro: Nenhum prato ou bebida selecionado.";
        exit;
    }
    if (empty($preco)) {
        echo "Erro: Preço não informado.";
        exit;
    }

    // Montando a query corretamente
    $query = "INSERT INTO pedidos 
        (id_mesa, id_funcionario, data_pedido, mesa, funcionario, bebida, mesa_nome, prato, mesa_numero, preco, item, qtd, estado, nome_cliente, quantidade) 
        VALUES (
            " . ($id_mesa === 'NULL' ? "NULL" : $id_mesa) . ",
            $id_funcionario,
            '$data_pedido',
            '$mesa_nome',
            '',
            '$bebida',
            '$mesa_nome',
            '$prato',
            '$mesa_numero',
            '$preco',
            '',
            1,
            'pendente',
            '',
            $quantidade
        )";

    if ($mysqli->query($query)) {
        echo "Pedido registrado com sucesso!";
    } else {
        echo "Erro ao registrar pedido: " . $mysqli->error;
    }
}
?>
