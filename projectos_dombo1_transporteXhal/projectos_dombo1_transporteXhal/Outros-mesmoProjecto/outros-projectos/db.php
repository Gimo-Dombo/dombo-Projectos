<?php
/* $mysqli = new mysqli('127.0.0.1', 'root', 'root', 'transporte_Xhal_android', 3306);

if ($mysqli->connect_error) {
    die('Erro na conexão: ' . $mysqli->connect_error);
}
    */


    
$host = "localhost";
$db_name = "sistema_transporte";
$username = "root";
$password = "";

$mysqli = new mysqli($host, $username, $password, $db_name);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

?>