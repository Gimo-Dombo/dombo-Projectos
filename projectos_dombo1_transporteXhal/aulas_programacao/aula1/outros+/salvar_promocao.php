<?php
include 'php/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prato_id = (int) $_POST['prato_id'];
    $categoria = $mysqli->real_escape_string($_POST['categoria']);
    $descricao = $mysqli->real_escape_string($_POST['descricao']);
    $preco_original = (float) $_POST['preco_original'];
    $preco_promocional = (float) $_POST['preco_promocional'];
    $dias = isset($_POST['dias']) ? implode(',', $_POST['dias']) : '';
    $acompanhantes = $mysqli->real_escape_string($_POST['acompanhantes']);

    // Upload da imagem
    $imagem_nome = '';
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $imagem_nome = 'promo_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['imagem']['tmp_name'], 'imagens/' . $imagem_nome);
    }

    $sql = "INSERT INTO promocoes 
            (prato_id, categoria, descricao, preco_original, preco_promocional, dias, acompanhantes, imagem, criado_em) 
            VALUES 
            ($prato_id, '$categoria', '$descricao', $preco_original, $preco_promocional, '$dias', '$acompanhantes', '$imagem_nome', NOW())";

    if ($mysqli->query($sql)) {
        echo "Promoção salva com sucesso!";
    } else {
        echo "Erro ao salvar promoção: " . $mysqli->error;
    }
}
?>
