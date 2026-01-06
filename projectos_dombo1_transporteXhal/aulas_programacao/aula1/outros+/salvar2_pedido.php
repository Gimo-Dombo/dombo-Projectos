<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';

// Define o tipo de retorno como JSON
header('Content-Type: application/json');

// Verifica se o funcionário está autenticado corretamente
if (!isset($_SESSION['id_funcionario']) || empty($_SESSION['id_funcionario'])) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Funcionário não autenticado.']);
    exit;
}

// Verifica se o tipo de acesso é permitido
if (!verificar_acesso(['funcionario-interacao', 'funcionario-balcao'], false)) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Acesso não autorizado.']);
    exit;
}

$id_funcionario = (int) $_SESSION['id_funcionario'];
$data_pedido = date('Y-m-d H:i:s');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dados_pedido'])) {
    $dados_json = $_POST['dados_pedido'];
    $pedidos = json_decode($dados_json, true);

    if (!is_array($pedidos) || count($pedidos) === 0) {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Nenhum pedido recebido.']);
        exit;
    }

    $erros = [];
    foreach ($pedidos as $pedido) {
        $mesa_nome   = $mysqli->real_escape_string($pedido['mesa_nome']);
        $mesa_numero = (int) $pedido['mesa_numero'];
        $prato       = $mysqli->real_escape_string($pedido['prato']);
        $bebida      = $mysqli->real_escape_string($pedido['bebida']);
        $preco       = (float) $pedido['preco'];
        $quantidade  = (int) $pedido['quantidade'];

        $query = "INSERT INTO pedidos (
            id_mesa, id_funcionario, data_pedido, mesa, funcionario, bebida,
            mesa_nome, prato, mesa_numero, preco, item, qtd, estado, nome_cliente, quantidade
        ) VALUES (
            NULL, $id_funcionario, '$data_pedido', '$mesa_nome', '', '$bebida',
            '$mesa_nome', '$prato', $mesa_numero, $preco, '', 1, 'pendente', '', $quantidade
        )";

        if (!$mysqli->query($query)) {
            $erros[] = "Erro ao inserir pedido: " . $mysqli->error;
        }
    }

    if (count($erros) > 0) {
        echo json_encode(['status' => 'erro', 'mensagem' => implode('; ', $erros)]);
    } else {
        echo json_encode(['status' => 'sucesso', 'mensagem' => 'Pedidos registrados com sucesso!']);
    }
} else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Requisição inválida.']);
}
?>
