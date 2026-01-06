<?php
require_once __DIR__ . '/vendor/autoload.php'; // Caminho para o autoload do mPDF
include 'php/conexao.php'; // Conexão com o banco de dados

$data = $_GET['data'] ?? '';
$mes = $_GET['mes'] ?? '';

$filtro = "";
$titulo = "Relatório de Pedidos";

if (!empty($data)) {
    $filtro = "WHERE DATE(data_pedido) = '" . $mysqli->real_escape_string($data) . "'";
    $titulo .= " - Dia " . date('d/m/Y', strtotime($data));
} elseif (!empty($mes)) {
    $filtro = "WHERE DATE_FORMAT(data_pedido, '%Y-%m') = '" . $mysqli->real_escape_string($mes) . "'";
    $titulo .= " - Mês " . date('m/Y', strtotime($mes));
}

$sql = "SELECT * FROM pedidos $filtro ORDER BY numero_mesa, id";
$result = $mysqli->query($sql);

$html = "<h2 style='text-align:center;'>$titulo</h2>";

if ($result->num_rows > 0) {
    $mesas = [];

    while ($row = $result->fetch_assoc()) {
        $chave = $row['nome_mesa'] . " - Mesa " . $row['numero_mesa'];
        $mesas[$chave][] = $row;
    }

    foreach ($mesas as $mesa => $pedidos) {
        $html .= "<h3>$mesa</h3>";
        $html .= "<table border='1' cellspacing='0' cellpadding='5' width='100%'>
                    <thead>
                        <tr>
                            <th>Prato</th>
                            <th>Bebida</th>
                            <th>Preço</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>";

        $totalMesa = 0;

        foreach ($pedidos as $p) {
            $preco = is_numeric($p['preco']) ? floatval($p['preco']) : 0;
            $totalMesa += $preco;

            $html .= "<tr>
                        <td>" . htmlspecialchars($p['prato']) . "</td>
                        <td>" . htmlspecialchars($p['bebida']) . "</td>
                        <td>" . number_format($preco, 2, ',', '.') . " MZN</td>
                        <td>" . date('d/m/Y H:i', strtotime($p['data_pedido'])) . "</td>
                    </tr>";
        }

        $html .= "<tr style='font-weight:bold; background:#f0f0f0;'>
                    <td colspan='2'>Total da Mesa</td>
                    <td colspan='2'>" . number_format($totalMesa, 2, ',', '.') . " MZN</td>
                  </tr>";

        $html .= "</tbody></table><br>";
    }
} else {
    $html .= "<p>Nenhum pedido encontrado para o período selecionado.</p>";
}

// Gerar PDF com mPDF
$mpdf = new \Mpdf\Mpdf();
$mpdf->WriteHTML($html);
$mpdf->Output("relatorio_pedidos.pdf", \Mpdf\Output\Destination::INLINE);
?>
