<?php
include 'db.php';

$sql = "SELECT a.id, a.atividade, a.data_atividade, u.nome AS usuario_nome
        FROM atividade a
        JOIN usuarios u ON a.usuario_id = u.id
        ORDER BY a.data_atividade DESC";
$result = mysqli_query($mysqli, $sql);

$atividades = [];
while ($row = mysqli_fetch_assoc($result)) {
    $atividades[] = $row;
}

echo json_encode($atividades);
?>