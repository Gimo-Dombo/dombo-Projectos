<?php
include __DIR__ . '/../php/conexao.php'; // Ajuste o caminho para o arquivo de conexão
// Verifica se o formulário foi enviado
/*   if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "erro", "mensagem" => "Método inválido."]);
    exit;
}
// Verifica se os dados necessários foram enviados
if (!isset($_POST['id'], $_POST['quantidade'], $_POST['tipo'])) {
    echo json_encode(["status" => "erro", "mensagem" => "Dados incompletos."]);
    exit;
}   */
// Sanitiza os dados recebidos
// Use mysqli_real_escape_string para evitar SQL Injection  
// $id = mysqli_real_escape_string($con, $_POST['id']);
// $quantidade_retirar = mysqli_real_escape_string($con, $_POST['quantidade']); 
// $tipo = mysqli_real_escape_string($con, $_POST['tipo']);
// $itens_por_caixa = isset($_POST['itens_por_caixa']) ? mysqli_real_escape_string($con, $_POST['itens_por_caixa']) : 0;
// Ou use intval para converter para inteiro
// $id = (int) $_POST['id'];
// $quantidade_retirar = (int) $_POST['quantidade'];
// $tipo = $_POST['tipo'];
// $itens_por_caixa = isset($_POST['itens_por_caixa']) ? (int) $_POST['itens_por_caixa'] : 0;
// Use intval para converter para inteiro
// Use mysqli_real_escape_string para evitar SQL Injection
// $id = mysqli_real_escape_string($con, $_POST['id']);
// $quantidade_retirar = mysqli_real_escape_string($con, $_POST['quantidade']);
// $tipo = mysqli_real_escape_string($con, $_POST['tipo']);
// $itens_por_caixa = isset($_POST['itens_por_caixa']) ? mysqli_real_escape_string($con, $_POST['itens_por_caixa']) : 0;
// Ou use intval para converter para inteiro
// $id = (int) $_POST['id'];
// $quantidade_retirar = (int) $_POST['quantidade'];

$id = (int) $_POST['id'];
$quantidade_retirar = (int) $_POST['quantidade'];
$tipo = $_POST['tipo'];
$itens_por_caixa = isset($_POST['itens_por_caixa']) ? (int) $_POST['itens_por_caixa'] : 0;

// Buscar o produto no estoque
$sql = "SELECT quantidade, unidade, itens_por_caixa FROM estoque WHERE id = '$id'";
$resultado = mysqli_query($mysqli, $sql);

if (mysqli_num_rows($resultado) === 0) {
    echo json_encode(["status" => "erro", "mensagem" => "Produto não encontrado."]);
    exit;
}

$produto = mysqli_fetch_assoc($resultado);
$quantidade_atual = (int) $produto['quantidade'];
$unidade = $produto['unidade'];
$itens_armazenados = (int) $produto['itens_por_caixa'];

$quantidade_final = $quantidade_atual;

if ($tipo === 'caixa') {
    $multiplicador = ($itens_por_caixa > 0) ? $itens_por_caixa : $itens_armazenados;
    if ($multiplicador <= 0) {
        echo json_encode(["status" => "erro", "mensagem" => "Itens por caixa inválido."]);
        exit;
    }
    $quantidade_final -= $quantidade_retirar * $multiplicador;
} else {
    $quantidade_final -= $quantidade_retirar;
}

if ($quantidade_final < 0) {
    echo json_encode(["status" => "erro", "mensagem" => "Estoque insuficiente para esta retirada."]);
    exit;
}

// Atualizar o estoque
$sql_update = "UPDATE estoque SET quantidade = '$quantidade_final' WHERE id = '$id'";
if (mysqli_query($mysqli, $sql_update)) {
    echo json_encode(["status" => "sucesso", "mensagem" => "Produto retirado com sucesso."]);
} else {
    echo json_encode(["status" => "erro", "mensagem" => "Erro ao atualizar o estoque."]);
}
?>
