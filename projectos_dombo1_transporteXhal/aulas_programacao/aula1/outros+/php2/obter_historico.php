<?php
include __DIR__ . '/../php/conexao.php';

$sql = "SELECT nome_produto, tipo, quantidade, data_hora FROM historico_estoque ORDER BY data_hora DESC";
$res = $mysqli->query($sql);

$historico = array();
while ($row = $res->fetch_assoc()) {
  $historico[] = $row;
}

echo json_encode($historico);
?>
