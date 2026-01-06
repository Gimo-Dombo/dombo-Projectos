<?php 
include 'php/conexao.php';

$id = $_POST['id'];
$categoria = $_POST['categoria'];
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];

if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
    $imagem = addslashes(file_get_contents($_FILES['imagem']['tmp_name']));
    $sql = "UPDATE cardapio_dia SET categoria = '$categoria', nome = '$nome', descricao = '$descricao', imagem = '$imagem' WHERE id = $id";
} else {
    $sql = "UPDATE cardapio_dia SET categoria = '$categoria', nome = '$nome', descricao = '$descricao' WHERE id = $id";
}

if (mysqli_query($mysqli, $sql)) {
    echo "Registro atualizado com sucesso!";
} else {
    echo "Erro: " . mysqli_error($mysqli);
}
?>
