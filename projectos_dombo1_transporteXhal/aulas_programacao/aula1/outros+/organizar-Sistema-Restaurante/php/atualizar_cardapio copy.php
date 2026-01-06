<?php
include __DIR__ . '/../../php/conexao.php'; 

$id = $_POST['id'];
$categoria = $_POST['categoria'];
$nome = $_POST['nome'];
$preco = $_POST['preco'];
$descricao = $_POST['descricao'];

// Se uma nova imagem foi enviada
if ($_FILES['imagem']['name']) {
    $imagem_nome = $_FILES['imagem']['name'];
    $imagem_temp = $_FILES['imagem']['tmp_name'];
    $caminho_destino = "imagens/" . $imagem_nome;

    if (move_uploaded_file($imagem_temp, $caminho_destino)) {
        $sql = "UPDATE cardapio_dia 
                SET categoria='$categoria', nome='$nome', preco='$preco', descricao='$descricao', imagem='$imagem_nome' 
                WHERE id=$id";
    } else {
        echo "Erro ao enviar a imagem.";
        exit;
    }
} else {
    $sql = "UPDATE cardapio_dia 
            SET categoria='$categoria', nome='$nome', preco='$preco', descricao='$descricao' 
            WHERE id=$id";
}

if (mysqli_query($mysqli, $sql)) {
    echo "Prato atualizado com sucesso!";
} else {
    echo "Erro ao atualizar: " . mysqli_error($mysqli);
}
?>
