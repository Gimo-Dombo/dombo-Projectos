<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

$sql = "SELECT id, nome FROM usuarios WHERE cargo IN ('gerente', 'funcionario-plus', 'funcionario-balcao', 'funcionario-interacao')";
if (!isset($mysqli)) {
    die('Database connection not initialized.');
}
$res = $mysqli->query($sql);

$dados = [];
while($row = $res->fetch_assoc()) {
    $dados[] = $row;
}

echo json_encode($dados);
?>
