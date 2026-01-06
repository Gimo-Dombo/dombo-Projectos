<?php
require 'php/conexao.php';

echo "<!DOCTYPE html>
<html lang='pt-br'>
<head>
  <meta charset='UTF-8'>
  <title>Resumo do Pedido</title>
  <link rel='stylesheet' href='estilo4.css'>
</head>
<body>
  <h1>Resumo do Pedido</h1>";

// Dados do formulário
$mesa = $_POST['mesa'] ?? '';
$funcionario = $_POST['funcionario'] ?? '';

// Mostrar dados da mesa e funcionário
echo "<p><strong>Mesa:</strong> $mesa</p>";
echo "<p><strong>Atendente:</strong> $funcionario</p>";

// Buscar pratos e bebidas do banco
$itens = [];

$query_dia = "SELECT * FROM cardapio_dia";
$query_bar = "SELECT * FROM cardapio_bar";

$res_dia = $mysqli->query($query_dia);
$res_bar = $mysqli->query($query_bar);

// Montar lista de itens com os dados e quantidades
while ($item = $res_dia->fetch_assoc()) {
  $id = $item['id'];
  $qtd = $_POST["quantidade_$id"] ?? 0;

  if ($qtd > 0) {
    $item['quantidade'] = $qtd;
    $item['tipo'] = 'Prato';
    $itens[] = $item;
  }
}

while ($item = $res_bar->fetch_assoc()) {
  $id = $item['id'];
  $qtd = $_POST["quantidade_bar_$id"] ?? 0;

  if ($qtd > 0) {
    $item['quantidade'] = $qtd;
    $item['tipo'] = 'Bebida';
    $itens[] = $item;
  }
}

// Exibir resumo
$total_geral = 0;

if (!empty($itens)) {
  echo "<table border='1' cellpadding='10' style='width:100%; border-collapse: collapse;'>";
  echo "<tr><th>Tipo</th><th>Nome</th><th>Qtd</th><th>Preço</th><th>Subtotal</th></tr>";

  foreach ($itens as $item) {
    $subtotal = $item['preco'] * $item['quantidade'];
    $total_geral += $subtotal;

    echo "<tr>
      <td>{$item['tipo']}</td>
      <td>{$item['nome']}</td>
      <td>{$item['quantidade']}</td>
      <td>MZN " . number_format($item['preco'], 2, ',', '.') . "</td>
      <td>MZN " . number_format($subtotal, 2, ',', '.') . "</td>
    </tr>";
  }

  echo "<tr>
    <td colspan='4' style='text-align:right; font-weight:bold;'>Total Geral:</td>
    <td><strong>MZN " . number_format($total_geral, 2, ',', '.') . "</strong></td>
  </tr>";
  echo "</table>";
} else {
  echo "<p style='color:red;'>Nenhum item foi selecionado.</p>";
}

echo "<br><a href='index.html'>← Voltar ao cardápio</a>";

echo "</body></html>";
?>
