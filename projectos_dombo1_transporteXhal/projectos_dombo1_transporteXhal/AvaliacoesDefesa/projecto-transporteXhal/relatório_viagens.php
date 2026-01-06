<?php
include 'database.php';

$sql = "
    SELECT v.id, r.nome_rota, u.nome AS motorista, v.horario_partida, v.horario_chegada 
    FROM viagens v
    JOIN rotas r ON v.rota_id = r.id
    JOIN usuarios u ON v.motorista_id = u.id
";
$result = $mysqli->query($sql);
$relatorio = [];
while ($row = $result->fetch_assoc()) {
    $relatorio[] = $row;
}
echo json_encode($relatorio);
?>