<?php
include __DIR__ . '/../../php/conexao.php'; 
$sql = "SELECT id, nome, categoria, descricao FROM cardapio_bar ORDER BY nome ASC";
$resultado = mysqli_query($mysqli, $sql);

$dados = [];
while ($row = mysqli_fetch_assoc($resultado)) {
    $dados[] = $row;
}

echo json_encode($dados);
?>
