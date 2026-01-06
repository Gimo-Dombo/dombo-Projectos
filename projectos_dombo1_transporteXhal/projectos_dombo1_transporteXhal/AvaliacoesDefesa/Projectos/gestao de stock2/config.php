<?php

// Sistema de login e registro   (config.php)

$host = 'localhost';
$db = 'supermercado';
$user = 'root';
$pass = '';

/*
try {
    $pdo = new PDO("mysql:host=$host; dbname=$db", $user, $pass);
    $pdo -> setAtribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro:  " . $e -> getMessage());
}
*/

$mysqli = new mysqli($host, $user, $pass, $db);
if($mysqli->connect_errno) {
    echo "Falha ao conectar: (" . $mysqli->connect_errno . ") " . $mysqli->connect_errno;
}

?>