<?php
require __DIR__ . '/vendor/autoload.php'; // Certifique-se de que o caminho está correto

use Dompdf\Dompdf;

include 'php/conexao.php';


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

$resultado = $mysqli->query($query);

// Gera HTML do relatório
$html = '<h1>Relatório de Pedidos</h1>';
if ($filtroFuncionario) $html .= "<p><strong>Funcionário:</strong> $filtroFuncionario</p>";
if ($filtroData) $html .= "<p><strong>Data:</strong> $filtroData</p>";

$html .= '<table border="1" width="100%" cellpadding="5" cellspacing="0">
  <thead>
    <tr>
      <th>ID</th><th>Data</th><th>Funcionário</th><th>Mesa</th>
      <th>Prato</th><th>Bebida</th><th>Preço (MZN)</th>
    </tr>
  </thead><tbody>';

while ($row = $resultado->fetch_assoc()) {
  $html .= "<tr>
    <td>{$row['pedido_id']}</td>
    <td>{$row['data_hora']}</td>
    <td>{$row['funcionario']}</td>
    <td>{$row['mesa_nome']} ({$row['mesa_numero']})</td>
    <td>".($row['nome_prato'] ?? '-')."</td>
    <td>".($row['nome_bebida'] ?? '-')."</td>
    <td>".number_format($row['preco'], 2)."</td>
  </tr>";
}

$html .= '</tbody></table>';

// Geração do PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream('relatorio_pedidos.pdf', ['Attachment' => false]);
exit;
