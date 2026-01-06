<?php
include __DIR__ . '/../php/conexao.php';

if (isset($_POST['nome_prato'], $_POST['pratos_por_panela'], $_POST['descricao'], $_POST['categoria'], $_POST['preco'])) {
    $nome = $mysqli->real_escape_string($_POST['nome_prato']);
    $descricao = $mysqli->real_escape_string($_POST['descricao']);
    $categoria = $mysqli->real_escape_string($_POST['categoria']);
    $preco = floatval($_POST['preco']);
    $por_panela = intval($_POST['pratos_por_panela']);

    // Se tiver upload de imagem, precisará tratar também
    // Por agora vamos deixar imagem como NULL (ou pode adaptar depois)
    $sql = "INSERT INTO cardapio_dia (nome, descricao, categoria, preco, pratos_por_panela)
            VALUES ('$nome', '$descricao', '$categoria', $preco, $por_panela)";
    
    if ($mysqli->query($sql)) {
        echo "Prato cadastrado com sucesso.";
    } else {
        echo "Erro ao cadastrar prato: " . $mysqli->error;
    }
} else {
    echo "Erro: todos os campos obrigatórios devem ser preenchidos.";
}
?>
