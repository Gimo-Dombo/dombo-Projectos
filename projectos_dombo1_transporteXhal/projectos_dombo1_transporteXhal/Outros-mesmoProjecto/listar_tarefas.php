<?php
include 'db.php';

$sql = "SELECT * FROM tarefas_agendadas ORDER BY data_agendada DESC";
$result = mysqli_query($mysqli, $sql);

$tarefas = [];
while ($row = mysqli_fetch_assoc($result)) {
    $tarefas[] = $row;
}

echo json_encode($tarefas);
?>	