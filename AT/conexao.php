<?php
// conexão com o banco de dados
$host = 'localhost';
$dbname = 'sistema_bancario'; // Altere para o nome do seu banco de dados
$username = 'root'; // Usuário padrão do XAMPP
$password = ''; // Senha padrão no XAMPP é vazia

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

?>