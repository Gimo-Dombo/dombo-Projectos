<?php
include 'conexao.php'; // Caminho correto da sua conexão

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $descricao = $_POST['descricao'];
    $preco_original = $_POST['preco_original'];
    $preco_promocional = $_POST['preco_promocional'];

    // Validar imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nomeImagem = uniqid() . '.' . $extensao;
        $destino = '../imagens/' . $nomeImagem;

        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
            $sql = "INSERT INTO promocoes (nome, categoria, descricao, preco_original, preco_promocional, imagem)
                    VALUES ('$nome', '$categoria', '$descricao', '$preco_original', '$preco_promocional', '$nomeImagem')";

            if ($mysqli->query($sql) === TRUE) {
                echo "Promoção cadastrada com sucesso!";
            } else {
                echo "Erro ao salvar no banco: " . $mysqli->error;
            }
        } else {
            echo "Erro ao salvar imagem.";
        }
    } else {
        echo "Imagem não enviada ou com erro.";
    }
} else {
    echo "Requisição inválida.";
}

$mysqli->close();
?>
