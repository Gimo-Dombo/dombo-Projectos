<?php

include 'db.php';

$sql = "SELECT n.*, u.nome FROM notificacoes n JOIN usuarios u ON n.usuario_id = u.id WHERE lida = '0' OR lida = '1'";
$result = mysqli_query($mysqli, $sql);
$notificacoes = [];
while ($row = mysqli_fetch_assoc($result)) {
    $notificacoes[] = $row;
}
echo json_encode($notificacoes);

?>