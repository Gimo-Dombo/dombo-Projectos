<?php
include 'php/conexao.php'; // Inclui o arquivo de conexão com o banco de dados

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

// Cabeçalhos para download do Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=relatorio_pedidos.xls");

echo "$titulo\n\n";

if ($result->num_rows > 0) {
    $mesas = [];

    while ($row = $result->fetch_assoc()) {
        $chave = $row['nome_mesa'] . " - Mesa " . $row['numero_mesa'];
        $mesas[$chave][] = $row;
    }

    foreach ($mesas as $mesa => $pedidos) {
        echo "$mesa\n";
        echo "Prato\tBebida\tPreço (MZN)\tData do Pedido\n";

        $totalMesa = 0;

        foreach ($pedidos as $p) {
            echo "{$p['prato']}\t{$p['bebida']}\t{$p['preco']}\t" . date('d/m/Y H:i', strtotime($p['data_pedido'])) . "\n";
            $totalMesa += $p['preco'];
        }

        echo "\t\tTotal da Mesa:\t" . number_format($totalMesa, 2) . "\n\n";
    }
} else {
    echo "Nenhum pedido encontrado.";
}
?>
