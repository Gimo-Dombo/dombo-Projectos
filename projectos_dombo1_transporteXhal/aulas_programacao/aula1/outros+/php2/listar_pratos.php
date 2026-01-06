<?php
include __DIR__ . '/../php/conexao.php';

header('Content-Type: application/json');

$sql = "SELECT id, nome FROM cardapio_dia"; // Ajuste a consulta conforme sua tabela
$result = $mysqli->query($sql);

$pratos = [];
if($result){
  while($row = $result->fetch_assoc()){
    $pratos[] = $row;
  }
}

echo json_encode($pratos);
?>
