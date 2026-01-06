<?php
include 'php/conexao.php';
session_start();

$filtro = "";
if (!empty($_GET['data'])) {
    $data = $mysqli->real_escape_string($_GET['data']);
    $filtro = "WHERE DATE(data_pedido) = '$data'";
} elseif (!empty($_GET['mes'])) {
    $mes = $mysqli->real_escape_string($_GET['mes']);
    $filtro = "WHERE DATE_FORMAT(data_pedido, '%Y-%m') = '$mes'";
}

$sql = "SELECT * FROM pedidos $filtro ORDER BY mesa_numero, id";
$result = $mysqli->query($sql);

?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Relatório de Pedidos</title>
  <style>
    body { font-family: Arial; padding: 20px; }
    form { margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    .mesa-titulo { background: #f0f0f0; font-weight: bold; }
  </style>
</head>
<body>
  <h2>Relatório de Pedidos por Mesa</h2>

  <form method="GET" action="">
    <label>Data:</label>
    <input type="date" name="data" value="<?= htmlspecialchars($_GET['data'] ?? '') ?>">
    <label>Mês:</label>
    <input type="month" name="mes" value="<?= htmlspecialchars($_GET['mes'] ?? '') ?>">
    <button type="submit">Filtrar</button>
  </form>

  <form method="GET" action="exportar_pdf.php" target="_blank">
    <input type="hidden" name="data" value="<?= htmlspecialchars($_GET['data'] ?? '') ?>">
    <input type="hidden" name="mes" value="<?= htmlspecialchars($_GET['mes'] ?? '') ?>">
    <button type="submit">📄 Exportar para PDF</button>
  </form>

  <form method="GET" action="exportar_excel.php" target="_blank">
    <input type="hidden" name="data" value="<?= htmlspecialchars($_GET['data'] ?? '') ?>">
    <input type="hidden" name="mes" value="<?= htmlspecialchars($_GET['mes'] ?? '') ?>">
    <button type="submit">📊 Exportar para Excel</button>
  </form>

<?php
if ($result->num_rows > 0) {
    $mesas = [];

    while ($row = $result->fetch_assoc()) {
        $chave = $row['mesa_nome'] . " - Mesa " . $row['mesa_numero'];
        $mesas[$chave][] = $row;
    }

    foreach ($mesas as $mesa => $pedidos) {
        echo "<h3 class='mesa-titulo'>$mesa</h3>";
        echo "<table>
            <tr><th>Prato</th><th>Bebida</th><th>Preço</th><th>Data</th></tr>";

        $totalMesa = 0;

        foreach ($pedidos as $p) {
            $preco = is_numeric($p['preco']) ? floatval($p['preco']) : 0;
            $totalMesa += $preco;

            echo "<tr>
                <td>" . htmlspecialchars($p['prato']) . "</td>
                <td>" . htmlspecialchars($p['bebida']) . "</td>
                <td>" . number_format($preco, 2, ',', '.') . " MZN</td>
                <td>" . date('d/m/Y H:i', strtotime($p['data_pedido'])) . "</td>
            </tr>";
        }

        echo "<tr style='background:#eee'><td colspan='2'><strong>Total Mesa</strong></td>
            <td colspan='2'><strong>" . number_format($totalMesa, 2, ',', '.') . " MZN</strong></td></tr>";
        echo "</table><br>";
    }
} else {
    echo "<p>Nenhum pedido encontrado para o período selecionado.</p>";
}
?>
</body>
</html>
