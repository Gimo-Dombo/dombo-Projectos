<?php
require_once 'db.php';

$viatura_id = $_POST['viatura_id'];
$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];

$query = "INSERT INTO localizacoes_viaturas (viatura_id, latitude, longitude) 
          VALUES ('$viatura_id', '$latitude', '$longitude')";
$result = mysqli_query($conn, $query);

if ($result) {
    echo "Localização atualizada com sucesso!";
} else {
    echo "Erro ao atualizar a localização!";
}
?>
