<?php
function registar_log($utilizador_id, $acao, $detalhes) {

    include('bancoDadosConnect.php');

    $sql = "INSERT INTO log (utilizador_id, acao, detalhes) VALUES ('$utilizador_id', '$acao', '$detalhes')";

    if($conexao -> query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}

// Exemplo de uso ao cadastrar produto

// codigo de cadastro de produto

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $validade = $_POST['validade'];

    $utilizador_id = $_SESSION['id'];
    $acao = "Cadastro de Produto";
    $detalhes = " Produto: $nome, Preco: $preco, Quantidade: $quantidade, Validade: $validade, Categoria: $categoria";

    registar_log($utilizador_id, $acao, $detalhes);

    $sql = "INSERT INTO produtos (nome, preco, quantidade, validade) VALUES ('$nome', '$preco', '$quantidade', '$validade')";

    if($conexao->query($sql) === TRUE) {
        echo "Produto cadastrado com sucesso";
    } else {
        echo "Erro: " . $sql . "<br>" . $conexao->error;
    }
}



?>