<?php
  include 'php/conexao.php';
/*
 $query = "
  SELECT p.id AS pedido_id, p.data_hora, u.nome AS funcionario, 
         pi.mesa_nome, pi.mesa_numero, 
         pi.prato_id, pi.bebida_id, pi.preco
  FROM pedidos p
  JOIN usuarios u ON p.usuario_id = u.id
  JOIN pedido_itens pi ON pi.pedido_id = p.id
  ORDER BY p.data_hora DESC
";  

$query = "
  SELECT p.id AS pedido_id, p.data_hora, u.nome AS funcionario, 
         pi.mesa_nome, pi.mesa_numero, 
         pr.nome_prato, b.nome_bebida, pi.preco
  FROM pedidos p
  JOIN usuarios u ON p.usuario_id = u.id
  JOIN pedido_itens pi ON pi.pedido_id = p.id
  LEFT JOIN pratos pr ON pi.prato_id = pr.id
  LEFT JOIN bebidas b ON pi.bebida_id = b.id
  ORDER BY p.data_hora DESC
";


$result = $mysqli->query($query);
$pedidos = [];

while ($row = $result->fetch_assoc()) {
    $pedidos[] = $row;
}

header('Content-Type: application/json');
echo json_encode($pedidos);
*/

$filtroFuncionario = $_GET['funcionario'] ?? '';
$filtroData = $_GET['data'] ?? '';

$query = "
  SELECT p.id AS pedido_id, p.data_hora, u.nome AS funcionario, 
         pi.mesa_nome, pi.mesa_numero, 
         pr.nome_prato, b.nome_bebida, pi.preco
  FROM pedidos p
  JOIN usuarios u ON p.usuario_id = u.id
  JOIN pedido_itens pi ON pi.pedido_id = p.id
  LEFT JOIN pratos pr ON pi.prato_id = pr.id
  LEFT JOIN bebidas b ON pi.bebida_id = b.id
  WHERE 1=1
";

if ($filtroFuncionario) {
  $nome = $mysqli->real_escape_string($filtroFuncionario);
  $query .= " AND u.nome LIKE '%$nome%'";
}

if ($filtroData) {
  $data = $mysqli->real_escape_string($filtroData);
  $query .= " AND DATE(p.data_hora) = '$data'";
}

$query .= " ORDER BY p.data_hora DESC";
//$result = $mysqli->query($query);
// $pedidos = [];

?>