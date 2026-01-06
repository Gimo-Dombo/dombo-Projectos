<?php
include('bd.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $validade = $_POST['validade'];
    $categoria = $_POST['categoria'];

    // Gerar série única para o produto
    $serie = uniqid();

    $sql = "INSERT INTO Produtos (serie, nome, preco, quantidade, validade, categoria) VALUES ('$serie', '$nome', '$preco', '$quantidade', '$validade', '$categoria')";

    if ($conexao->query($sql) === TRUE) {
        echo "Produto cadastrado com sucesso!";
    } else {
        echo "Erro: " . $sql . "<br>" . $conexao->error;
    }
}
?>
