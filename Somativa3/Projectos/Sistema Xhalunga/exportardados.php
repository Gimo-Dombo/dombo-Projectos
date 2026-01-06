<?php

session_start();
include("bancoDados.php");

if($_SESSION['categoria'] != 'gerente') {
    echo "Acesso negado!";
    exit;
}

header('Content-Type:text/csv');
header('Content-Disposition: attachment; filename = export.csv');

$output = fopen('php://output', 'w');
fputcsv($output, array('ID', 'Nome', 'Quantidade', 'Preco'));

$sql = "SELECT * FROM produtos";
$produtos = $conexao->query($sql);

while($row = $produtos->fetch_assoc()) {
    fputcsv($output, $row);

}

fclose($output);
exit;

?>