<?php
$mysqli = new mysqli('localhost', 'root', '', 'sistema_de_transporte');

if ($mysqli->connect_error) {
    die('Erro na conexão: ' . $mysqli->connect_error);
}
?>