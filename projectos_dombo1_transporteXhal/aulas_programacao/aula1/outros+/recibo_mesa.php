<?php
// Verifica se os parâmetros foram passados corretamente
$nome = isset($_GET['nome']) ? $_GET['nome'] : '';
$numero = isset($_GET['numero']) ? $_GET['numero'] : '';

if ($nome === '' || $numero === '') {
    die("Parâmetros 'nome' e 'numero' da mesa são obrigatórios.");
}

include 'php/conexao.php'; // Conexão com o banco de dados

// Atenção: Use nomes corretos das colunas da tabela 'pedidos' (ajustado aqui para mesa_nome e mesa_numero)
$nome = $mysqli->real_escape_string($nome);
$numero = (int) $numero;

$sql = "SELECT * FROM pedidos WHERE mesa_nome='$nome' AND mesa_numero=$numero ORDER BY id DESC";
$result = $mysqli->query($sql);

$pedidos = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $pedidos[] = $row;
    $total += is_numeric($row['preco']) ? floatval($row['preco']) : 0;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Recibo - Mesa <?php echo htmlspecialchars($numero); ?></title>
  <style>
    body { font-family: Arial; margin: 20px; }
    h2, p { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    .total { font-weight: bold; background-color: #eee; }
    .print-btn { margin-top: 20px; text-align: center; }
  </style>
</head>
<body>
  <h2>Recibo de Pedido</h2>
  <p>Mesa: <strong><?php echo htmlspecialchars($nome); ?> - Nº <?php echo htmlspecialchars($numero); ?></strong></p>

  <table>
    <thead>
      <tr><th>Prato</th><th>Bebida</th><th>Preço (MZN)</th></tr>
    </thead>
    <tbody>
      <?php if (count($pedidos) > 0): ?>
        <?php foreach ($pedidos as $p): ?>
        <tr>
          <td><?= htmlspecialchars($p['prato']) ?></td>
          <td><?= htmlspecialchars($p['bebida']) ?></td>
          <td><?= number_format($p['preco'], 2, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <tr class="total">
          <td colspan="2">Total</td>
          <td><?= number_format($total, 2, ',', '.') ?> MZN</td>
        </tr>
      <?php else: ?>
        <tr><td colspan="3">Nenhum pedido encontrado para esta mesa.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="print-btn">
    <button onclick="window.print()">🖨️ Imprimir</button>
  </div>
</body>
</html>
