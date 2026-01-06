<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['funcionario-interacao', 'funcionario-balcao']);

// Obter dados do usuário logado
$uid = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 0;
$user = [];

if ($uid > 0) {
    $res = $mysqli->query("SELECT * FROM usuarios WHERE id = $uid");
    if ($res && $res->num_rows > 0) {
        $user = $res->fetch_assoc();
    }
}

// Processar envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitização e validação dos dados do formulário
    $mesa_nome   = isset($_POST['mesa_nome']) ? trim($mysqli->real_escape_string($_POST['mesa_nome'])) : '';
    $mesa_numero = isset($_POST['mesa_numero']) ? (int)$_POST['mesa_numero'] : 0;
    $prato       = isset($_POST['prato']) ? trim($mysqli->real_escape_string($_POST['prato'])) : '';
    $bebida      = isset($_POST['bebida']) ? trim($mysqli->real_escape_string($_POST['bebida'])) : '';
    $preco       = isset($_POST['preco']) ? (float)$_POST['preco'] : 0.00;
    $quantidade  = isset($_POST['quantidade']) ? (int)$_POST['quantidade'] : 1;
    $id_mesa     = (isset($_POST['id_mesa']) && is_numeric($_POST['id_mesa'])) ? (int)$_POST['id_mesa'] : null;

    // Verifica autenticação do funcionário
    if (!isset($_SESSION['id_funcionario']) || !is_numeric($_SESSION['id_funcionario'])) {
        echo "Erro: Funcionário não autenticado.";
        exit;
    }

    $id_funcionario = (int)$_SESSION['id_funcionario'];
    $data_pedido = date("Y-m-d H:i:s");

    // Query de inserção no banco
    $query = "INSERT INTO pedidos (
                    id_mesa, id_funcionario, data_pedido, mesa, funcionario, bebida,
                    mesa_nome, prato, mesa_numero, preco, item, qtd, estado, nome_cliente, quantidade
              ) VALUES (
                    " . ($id_mesa !== null ? $id_mesa : "NULL") . ",
                    $id_funcionario,
                    '$data_pedido',
                    '$mesa_nome',
                    '',
                    '$bebida',
                    '$mesa_nome',
                    '$prato',
                    $mesa_numero,
                    $preco,
                    '',
                    1,
                    'pendente',
                    '',
                    $quantidade
              )";

    // Executa a query
    if ($mysqli->query($query)) {
        echo "Pedido registado com sucesso!";
    } else {
        echo "Erro ao registar pedido: " . $mysqli->error;
    }
}
?>

