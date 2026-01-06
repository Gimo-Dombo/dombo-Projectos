<?php
require_once 'db.php';

$viatura_id = $_GET['viatura_id'];

$query = "SELECT latitude, longitude FROM localizacoes_viaturas WHERE viatura_id = '$viatura_id' ORDER BY data_registro DESC LIMIT 1";
$result = mysqli_query($conn, $query);

$location = mysqli_fetch_assoc($result);
echo json_encode($location);
?>
