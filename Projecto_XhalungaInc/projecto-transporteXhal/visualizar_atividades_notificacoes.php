<?php

include 'db.php';

$sql = "SELECT a.*, u.nome FROM atividades a JOIN usuarios u ON a.usuario_id = u.id ORDER BY data_atividade DESC";
$result = mysqli_query($mysqli, $sql);
$atividades = [];
while ($row = mysqli_fetch_assoc($result)) {
    $atividades[] = $row;
}
echo json_encode($atividades);

?>