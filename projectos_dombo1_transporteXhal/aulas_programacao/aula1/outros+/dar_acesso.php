<?php
include 'php/conexao.php';

// Verifica se um ID foi enviado via POST
$id = $_POST['id'] ?? null;

if ($id) {
    // Atualiza o acesso do recrutamento
    $sql = "UPDATE configuracoes_recrutamento SET tem_acesso = 1 WHERE id = $id";

    if ($mysqli->query($sql)) {
        echo "<script>alert('Acesso concedido com sucesso!'); location.href='listar_configuracoes.php';</script>";
    } else {
        echo "Erro: " . $mysqli->error;
    }
} else {
    echo "ID inválido.";
}

?>