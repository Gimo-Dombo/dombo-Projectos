<?php

include 'db.php';

$sql = "INSERT INTO logins (usuario_id) VALUES ($usuario_id)";
mysqli_query($mysqli, $sql);

?>