<?php

include 'db.php';
//session_star();

$sql = "INSERT INTO logins (usuario_id) VALUES ($usuario_id)";
mysqli_query($mysqli, $sql);

?>