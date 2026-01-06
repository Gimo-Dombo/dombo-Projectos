
<?php
require_once 'database.php';

$proprietario_id = $_GET['proprietario_id'];

$query = "SELECT v.matricula, v.modelo, v.capacidade, m.nome AS motorista, c.nome AS cobrador
          FROM viaturas v
          LEFT JOIN motoristas m ON v.id = m.viatura_id
          LEFT JOIN cobradores c ON v.id = c.viatura_id
          WHERE v.proprietario_id = '$proprietario_id'";

$result = $conn->query($query);

$viaturas = array();
while ($row = $result->fetch_assoc()) {
    $viaturas[] = $row;
}

echo json_encode($viaturas);

$conn->close();
?>
