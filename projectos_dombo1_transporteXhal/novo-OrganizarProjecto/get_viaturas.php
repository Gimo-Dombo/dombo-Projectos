<?php
require_once 'database.php';

// Definir cabeçalhos para JSON
header('Content-Type: application/json');


// Consultar viaturas disponíveis
$sqlViaturas = "SELECT id, matricula, tipo_veiculo FROM viaturas"; // WHERE disponivel = 1";
$result = mysqli_query($conn, $sqlViaturas);

if (!$result) {
    // Retornar erro caso a consulta falhe
    echo json_encode(['error' => 'Erro ao consultar viaturas: ' . mysqli_error($conn)]);
    exit;
}

$viaturas = [];
while ($row = mysqli_fetch_assoc($result)) {
    $viaturas[] = $row;
}

// Retornar viaturas em formato JSON
echo json_encode($viaturas);

// Fechar conexão com o banco de dados
mysqli_close($conn);
?>
