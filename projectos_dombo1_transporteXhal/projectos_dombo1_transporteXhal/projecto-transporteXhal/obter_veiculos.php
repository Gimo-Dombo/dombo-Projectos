<?php
include 'db.php'; // Inclua seu arquivo de conexão com o banco de dados

$sql = "SELECT id, tipo_veiculo FROM viaturas";
$result = mysqli_query($mysqli, $sql);

$veiculos = array();
while ($row = mysqli_fetch_assoc($result)) {
    $veiculos[] = $row;
}

echo json_encode($veiculos);
?>
