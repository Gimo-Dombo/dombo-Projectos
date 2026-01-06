<?php
include 'php/conexao.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $mysqli->query("DELETE FROM configuracoes_recrutamento WHERE id = $id");
    echo "<script>alert('Registro excluído com sucesso!'); location.href='listar_configuracoes.php';</script>";
} else {
    echo "ID inválido!";
}
?>
