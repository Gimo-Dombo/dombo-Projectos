<?php
require_once 'database.php';

header('Content-Type: application/json');
/*
try {
    // Consulta para buscar os proprietários
    $query = "SELECT id, nome FROM proprietario";
    $result = $conn->query($query);

    $proprietarios = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $proprietarios[] = $row;
        }
    }

    // Retornando os proprietários em formato JSON
    echo json_encode($proprietarios);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Erro ao buscar proprietários."]);
}

// Fechar a conexão com o banco de dados
$conn->close();
*/

$query = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'proprietario'";
$result = $conn->query($query);

$proprietarios = array();
while ($row = $result->fetch_assoc()) {
    $proprietarios[] = $row;
}

echo json_encode($proprietarios);

$conn->close();

?>
