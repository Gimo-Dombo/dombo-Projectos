<?php
$mysqli = new mysqli('127.0.0.1', 'root', 'root', 'transporte_Xhal_android', 3306);

if ($mysqli->connect_error) {
    die('Erro na conexão: ' . $mysqli->connect_error);
}
?>