<?php
include 'php/conexao.php';

$sql = "SELECT * FROM pedidos ORDER BY mesa_numero, id DESC";
$result = $mysqli->query($sql);

$mesas = [];

while ($row = $result->fetch_assoc()) {
    $key = $row["mesa_nome"] . " - Mesa " . $row["mesa_numero"];
    $mesas[$key][] = $row;
}

foreach ($mesas as $mesa => $pedidos) {
    echo "<div class='mesa'>";
    echo "<h3>$mesa</h3>";
    echo "<table border='1' cellspacing='0' cellpadding='5'>
            <tr>
                <th>Prato</th>
                <th>Bebida</th>
                <th>Preço</th>
            </tr>";

    $total = 0;

    foreach ($pedidos as $p) {
        // Verifica se o preço é válido
        $preco = is_numeric($p['preco']) ? floatval($p['preco']) : 0;

        echo "<tr>
                <td>" . htmlspecialchars($p['prato']) . "</td>
                <td>" . htmlspecialchars($p['bebida']) . "</td>
                <td>" . number_format($preco, 2, ',', '.') . " MZN</td>
              </tr>";

        $total += $preco;
    }

    echo "<tr style='background:#eee'>
            <td colspan='2'><strong>Total</strong></td>
            <td><strong>" . number_format($total, 2, ',', '.') . " MZN</strong></td>
          </tr>";
    echo "</table></div><br>";
}
?>
