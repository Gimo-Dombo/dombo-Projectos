<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

$res = $mysqli->query("SELECT * FROM estoque");

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Produto</th><th>Quantidade</th><th>Unidade</th></tr>";

while ($row = $res->fetch_assoc()) {
    $alerta = $row['quantidade'] <= $row['alerta_minimo'] ? "style='color:red;font-weight:bold'" : "";
    echo "<tr>
            <td>{$row['nome_produto']}</td>
            <td $alerta>{$row['quantidade']}</td>
            <td>{$row['unidade']}</td>
          </tr>";
}

echo "</table>";
?>
