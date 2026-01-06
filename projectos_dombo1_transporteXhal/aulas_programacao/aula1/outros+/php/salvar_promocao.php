<?php
include 'conexao.php'; // Certifique-se que $mysqli está definido aqui

// Verificar se os campos obrigatórios estão presentes
if (
    isset($_POST['prato_id']) &&
    isset($_POST['preco_original']) &&
    isset($_POST['preco_promocional'])
) {
    $prato_id = (int) $_POST['prato_id'];
    $preco_original = (float) $_POST['preco_original'];
    $preco_promocional = (float) $_POST['preco_promocional'];

    // Lidar com campos opcionais
    $dias = isset($_POST['dias']) ? implode(',', $_POST['dias']) : '';
    $acompanhantes = isset($_POST['acompanhantes']) ? implode(',', $_POST['acompanhantes']) : '';

    // Montar a query (valores já tratados e seguros)
    $sql = "INSERT INTO promocoes (prato_id, preco_original, preco_promocional, dias, acompanhantes)
            VALUES ($prato_id, $preco_original, $preco_promocional, '$dias', '$acompanhantes')";

    // Executar a query
    if ($mysqli->query($sql) === TRUE) {
        echo "Promoção cadastrada com sucesso!";
    } else {
        echo "Erro ao cadastrar promoção: " . $mysqli->error;
    }
} else {
    echo "Erro: Campos obrigatórios não foram enviados.";
}

$mysqli->close();
?>
