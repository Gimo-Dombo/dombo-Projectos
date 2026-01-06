<?php
include "php/conexao.php";

// Verifica se todos os campos obrigatórios foram enviados
if (
    isset($_POST['usuario_id'], $_POST['categoria'], $_POST['nome'], $_POST['preco'], $_POST['descricao']) &&
    isset($_POST['id']) && is_numeric($_POST['id'])
) {
    $id = (int) $_POST['id']; // ID do item no banco
    $usuario_id = (int) $_POST['usuario_id'];
    $categoria = mysqli_real_escape_string($mysqli, $_POST['categoria']);
    $nome = mysqli_real_escape_string($mysqli, $_POST['nome']);
    $preco = mysqli_real_escape_string($mysqli, $_POST['preco']);
    $descricao = mysqli_real_escape_string($mysqli, $_POST['descricao']);

    // Verifica se foi enviada uma imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $imagem_nome = basename($_FILES['imagem']['name']);
        $imagem_temp = $_FILES['imagem']['tmp_name'];
        $caminho_destino = "imagens/" . $imagem_nome;

        // Move o arquivo para a pasta destino
        if (move_uploaded_file($imagem_temp, $caminho_destino)) {
            $sql = "UPDATE cardapio_bar 
                    SET categoria='$categoria', nome='$nome', preco='$preco', descricao='$descricao', imagem='$imagem_nome' 
                    WHERE id=$id";
        } else {
            echo "Erro ao enviar a imagem.";
            exit;
        }
    } else {
        // Atualiza sem imagem
        $sql = "UPDATE cardapio_bar 
                SET categoria='$categoria', nome='$nome', preco='$preco', descricao='$descricao' 
                WHERE id=$id";
    }

    // Executa a query
    if (mysqli_query($mysqli, $sql)) {
        echo "Item do bar atualizado com sucesso!";
    } else {
        echo "Erro ao atualizar: " . mysqli_error($mysqli);
    }

} else {
    echo "Erro: Dados incompletos ou inválidos.";
}
?>
