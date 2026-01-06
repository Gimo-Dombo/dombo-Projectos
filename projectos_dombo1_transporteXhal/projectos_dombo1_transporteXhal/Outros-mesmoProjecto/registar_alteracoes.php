<?php

include 'db.php';

$sql = "INSERT INTO alteracoes_pendentes (usuario_id, detalhes) VALUES ($usuario_id, 'Alteração solicitada pelo administrador')";
mysqli_query($mysqli, $sql);

?>	