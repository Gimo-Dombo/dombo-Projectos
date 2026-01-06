<?php
$host = "localhost";
$user = "root"; // Altere se necessário
$password = ""; // Altere se necessário
$dbname = "loja_virtual";

// Conectando ao banco de dados
$conn = new mysqli($host, $user, $password, $dbname);

// Verificando a conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Obtendo os produtos do banco de dados
$sql = "SELECT * FROM produtos";
$result = $conn->query($sql);

$produtos = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $produtos[] = $row;
    }
}

// Retornando os produtos em JSON
echo json_encode($produtos);

$conn->close();
?>
