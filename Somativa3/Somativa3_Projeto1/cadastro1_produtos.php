<?php
include('bancoDadosConect.php');

session_start();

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

        // Registar atividade
      $utilizador_id = $_SESSION['utilizador_id'];
      $sql = "INSERT INTO logs (utilizador_id, acao) VALUES ('$utilizador_id', 'Adicionou produto $nome')";
      $conexao->query($sql);

        echo "Produto cadastrado com sucesso!";
    } else {
        echo "Erro: " . $sql . "<br>" . $conexao->error;
    }
}
?>
