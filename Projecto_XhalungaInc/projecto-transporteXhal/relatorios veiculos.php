<?php
header('Content-Type: application/json');
session_start();

// Verificar se o usuário é admin
if (!isset($_SESSION['username']) || $_SESSION['tipo_usuario'] !== 'admin') {
    echo json_encode(["status" => "erro", "mensagem" => "Acesso negado."]);
    exit();
}

include('bd.php');

$sql_veiculos = "SELECT v.id, v.modelo, v.status, m.data_manutencao
                 FROM veiculos v
                 LEFT JOIN manutencao m ON v.id = m.veiculo_id
                 ORDER BY v.modelo";
$result_veiculos = $mysqli->query($sql_veiculos);

$veiculos = [];
while ($row = $result_veiculos->fetch_assoc()) {
    $veiculos[] = $row;
}

echo json_encode(["status" => "sucesso", "veiculos" => $veiculos]);

$mysqli->close();
?>