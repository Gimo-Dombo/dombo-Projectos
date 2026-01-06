<?php
require_once 'db.php';

$query = "SELECT id, matricula, tipo_veiculo FROM viaturas WHERE status = 'ativo'";
$result = mysqli_query($conn, $query);

$viaturas = [];
while ($row = mysqli_fetch_assoc($result)) {
    $viaturas[] = $row;
}

echo json_encode($viaturas);
?>
