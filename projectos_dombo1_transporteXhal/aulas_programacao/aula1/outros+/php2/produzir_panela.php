<?php
// produzir_panela.php

include __DIR__ . '/../php/conexao.php'; // conexão mysqli

$prato_id = $_POST['prato_id'];
$quantidade_panela = $_POST['quantidade_panela'];

// Buscar quantidade de pratos que uma panela produz
$res = $mysqli->query("SELECT pratos_por_panela FROM cardapio_dia WHERE id = $prato_id");
$row = $res->fetch_assoc();
$pratos_por_panela = $row['pratos_por_panela'];
$total_pratos = $pratos_por_panela * $quantidade_panela;

// Buscar ingredientes e verificar se há no estoque
$ingredientes = $mysqli->query("
  SELECT ep.ingrediente_id, ep.quantidade_por_panela, e.quantidade, e.nome_produto AS nome
  FROM ingredientes_prato ep
  JOIN estoque e ON e.id = ep.ingrediente_id
  WHERE ep.prato_id = $prato_id
");

while ($row = $ingredientes->fetch_assoc()) {
  $necessario = $row['quantidade_por_panela'] * $quantidade_panela;
  if ($row['quantidade'] < $necessario) {
    exit("Estoque insuficiente para ingrediente: " . $row['nome']);
  }
}

// Subtrair ingredientes do estoque
$ingredientes->data_seek(0); // voltar para o início
while ($row = $ingredientes->fetch_assoc()) {
  $id = $row['ingrediente_id'];
  $usar = $row['quantidade_por_panela'] * $quantidade_panela;
  $conn->query("UPDATE estoque SET quantidade = quantidade - $usar WHERE id = $id");
}

// Registrar panela produzida
$mysqli->query("INSERT INTO panelas (prato_id, quantidade_panela, pratos_disponiveis)
              VALUES ($prato_id, $quantidade_panela, $total_pratos)");

echo "Panela produzida com sucesso.";

?>