<?php
session_start();
include 'acesso.php';
verificar_acesso(['gerente', 'funcionario-interacao', 'funcionario-balcao']);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Relatório de Pedidos</title>
  <link rel="stylesheet" href="estilo7b.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="listar1_pedidos.js"></script>
</head>
<body>

<h2>Relatório de Pedidos</h2>
<table id="tabelaRelatorio" border="1">
  <thead>
    <tr>
      <th>ID Pedido</th>
      <th>Data/Hora</th>
      <th>Funcionário</th>
      <th>Mesa</th>
      <th>ID Prato</th>
      <th>ID Bebida</th>
      <th>Preço</th>
    </tr>
  </thead>
  <tbody>
    <!-- Conteúdo será preenchido via AJAX -->
  </tbody>
</table>

<button onclick="window.print()">Imprimir Relatório</button>


</body>
</html>
