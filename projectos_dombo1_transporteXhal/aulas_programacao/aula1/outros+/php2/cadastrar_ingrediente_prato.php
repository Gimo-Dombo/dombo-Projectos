<?php
include __DIR__ . '/../php/conexao.php';

// Verifique se os campos foram enviados corretamente
if (isset($_POST['prato_id'], $_POST['ingrediente_id'], $_POST['quantidade_por_panela'])) {
    $prato_id = intval($_POST['prato_id']);
    $ingrediente_id = intval($_POST['ingrediente_id']);
    $qtd = floatval($_POST['quantidade_por_panela']);

    $sql = "INSERT INTO ingredientes_prato (prato_id, ingrediente_id, quantidade_por_panela)
            VALUES ($prato_id, $ingrediente_id, $qtd)";
    
    if ($mysqli->query($sql)) {
        echo "Ingrediente adicionado ao prato.";
    } else {
        echo "Erro ao adicionar ingrediente: " . $mysqli->error;
    }

} else {
    echo "Erro: dados incompletos. Certifique-se de enviar prato_id, ingrediente_id e quantidade_por_panela.";
}
?>
