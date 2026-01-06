<?php
include('bd.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produto_id = $_POST['produto_id'];
    $quantidade = $_POST['quantidade'];
    $utilizador_id = $_SESSION['id'];

    // Verificar se o produto existe e a quantidade disponível
    $sql = "SELECT quantidade FROM Produtos WHERE id='$produto_id'";
    $result = $conexao->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['quantidade'] >= $quantidade) {
           
            // Atualizar a quantidade do produto

            $nova_quantidade = $row['quantidade'] - $quantidade;
            $sql_update = "UPDATE Produtos SET quantidade='$nova_quantidade' WHERE id='$produto_id'";
           
            if ($conexao->query($sql_update) === TRUE) {
               
                // Registar a retirada
                $sql_retirada = "INSERT INTO RetiradaProdutos (produto_id, usuario_id, quantidade) VALUES ('$produto_id', '$utilizador_id', '$quantidade')";
               
                if ($conexao->query($sql_retirada) === TRUE) {
                    echo "Produto retirado com sucesso!";
                } else {
                    echo "Erro ao registrar a retirada: " . $conexao->error;
                }
            } else {
                echo "Erro ao atualizar a quantidade do produto: " . $conexao->error;
            }
        } else {
            echo "Quantidade insuficiente em estoque.";
        }
    } else {
        echo "Produto não encontrado.";
    }
}
?>
