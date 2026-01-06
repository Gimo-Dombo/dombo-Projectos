<?php
include __DIR__ . '/../../php/conexao.php'; 

$sql = "SELECT id, nome FROM cardapio_dia ORDER BY nome ASC";
$resultado = mysqli_query($mysqli, $sql);

$dados = [];
while ($row = mysqli_fetch_assoc($resultado)) {
    $dados[] = $row;
}

echo json_encode($dados);
?>
