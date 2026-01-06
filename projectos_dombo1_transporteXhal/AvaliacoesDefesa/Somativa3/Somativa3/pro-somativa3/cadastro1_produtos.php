<?php
include('bancoDadosConect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $validade = $_POST['validade'];
    $tipo_material = $_POST['tipo_material'];
    $disponivel = $_POST['disponivel'];

    // Gerar série única para o produto
    $serie = uniqid();

    $sql = "INSERT INTO Produtos (serie, nome, preco, quantidade, validade, tipo_material, disponivel) VALUES ('$serie', '$nome', '$preco', '$quantidade', '$validade', '$tipo_material', '$disponivel')";

    if ($conexao->query($sql) === TRUE) {
        echo "Produto cadastrado com sucesso!";
    } else {
        echo "Erro: " . $sql . "<br>" . $conexao->error;
    }
}
?>
