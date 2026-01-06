<?php
$mysqli = new mysqli('localhost', 'root', '', 'transporte_Xhal_android');

if ($mysqli->connect_error) {
    die('Erro na conexão: ' . $mysqli->connect_error);
}
?>