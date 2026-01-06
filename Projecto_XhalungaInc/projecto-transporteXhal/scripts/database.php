<?php
$host = "127.0.0.1";
$db_name = "transporte_Xhal_android";
$username = "root";
$password = "root";

$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
