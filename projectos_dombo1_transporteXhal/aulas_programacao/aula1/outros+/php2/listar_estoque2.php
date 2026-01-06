<?php
include __DIR__ . '/../php/conexao.php';

header('Content-Type: application/json');

$sql = "SELECT id, nome_produto, categoria FROM estoque"; // Ajuste conforme sua tabela de ingredientes
$result = $mysqli->query($sql);

$ingredientes = [];
if($result){
  while($row = $result->fetch_assoc()){
    $ingredientes[] = $row;
  }
}

echo json_encode($ingredientes);
?>
