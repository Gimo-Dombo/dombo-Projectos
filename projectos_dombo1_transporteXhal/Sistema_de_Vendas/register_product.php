<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $categoria_id = $_POST['categoria_id'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $unidade = $_POST['unidade'];

    $sql = "SELECT * FROM produtos WHERE nome = '$nome' AND categoria_id = '$categoria_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $produto = $result->fetch_assoc();
        $nova_quantidade = $produto['quantidade'] + $quantidade;
        $sql = "UPDATE produtos SET quantidade = '$nova_quantidade' WHERE id = " . $produto['id'];
    } else {
        $sql = "INSERT INTO produtos (nome, categoria_id, preco, quantidade, unidade) VALUES ('$nome', '$categoria_id', '$preco', '$quantidade', '$unidade')";
    }

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['status' => 'success', 'message' => 'Produto registrado com sucesso']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Erro ao registrar produto']);
    }
}
?>
