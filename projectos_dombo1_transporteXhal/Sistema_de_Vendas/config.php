
<?php
$host = 'localhost';
$db = 'sistema_de_vendas';
$user = 'root';
$pass = '';

// Criação da conexão
$conn = new mysqli($host, $user, $pass, $db);

// Verificação de erros de conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
