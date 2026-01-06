<?php
$host = 'localhost'; // ou o endereço do servidor MySQL
$username = 'root';  // nome de usuário do banco de dados
$password = '';      // senha do banco de dados
$dbname = 'transporte'; // nome do banco de dados

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Conexão falhou: " . mysqli_connect_error());
}
?>
