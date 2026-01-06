<?php
function conectarDB() {
    $host   = 'localhost';
    $dbname = 'banco_atendimento';
    $username = 'root';
    $password = '';

    $conn = mysqli_connect($host, $username, $password, $dbname);
    if (!$conn) {
        die("Erro na conexão: " . mysqli_connect_error());
    }
    return $conn;
}
$conn = conectarDB(); // variável global para uso nos demais arquivos
?>
