<?php
header('Content-Type: application/json');
session_start();

// Verificar se o usuário está logado
if (!isset($_SESSION['username']) || $_SESSION['tipo_usuario'] !== 'motorista') {
    echo json_encode(["status" => "erro", "mensagem" => "Acesso negado."]);
    exit();
}

include('db.php');



// Obter o ID do motorista logado
$username = $_SESSION['username'];
$sql_motorista = "SELECT * FROM motoristas WHERE username = '$username'";
$result_motorista = $mysqli->query($sql_motorista);

if ($result_motorista->num_rows > 0) {
    $motorista = $result_motorista->fetch_assoc();

    // Buscar informações adicionais
    $veiculo_id = $motorista['veiculo_id'];
    $sql_veiculo = "SELECT * FROM veiculos WHERE id = $veiculo_id";
    $result_veiculo = $mysqli->query($sql_veiculo);
    $veiculo = $result_veiculo->fetch_assoc();

    $proprietario_id = $veiculo['proprietario_id'];
    $sql_proprietario = "SELECT * FROM proprietarios WHERE id = $proprietario_id";
    $result_proprietario = $mysqli->query($sql_proprietario);
    $proprietario = $result_proprietario->fetch_assoc();

    $cobrador_id = $motorista['cobrador_id'];
    $sql_cobrador = "SELECT * FROM cobradores WHERE id = $cobrador_id";
    $result_cobrador = $mysqli->query($sql_cobrador);
    $cobrador = $result_cobrador->fetch_assoc();

    // Número de acidentes do veículo
    $sql_acidentes = "SELECT COUNT(*) AS total_acidentes FROM acidentes WHERE veiculo_id = $veiculo_id";
    $result_acidentes = $mysqli->query($sql_acidentes);
    $acidentes = $result_acidentes->fetch_assoc();

    // Número de reclamações
    $sql_reclamacoes = "SELECT COUNT(*) AS total_reclamacoes FROM reclamacoes WHERE motorista_id = " . $motorista['id'];
    $result_reclamacoes = $mysqli->query($sql_reclamacoes);
    $reclamacoes = $result_reclamacoes->fetch_assoc();

    echo json_encode([
        "status" => "sucesso",
        "motorista" => $motorista,
        "veiculo" => $veiculo,
        "proprietario" => $proprietario,
        "cobrador" => $cobrador,
        "acidentes" => $acidentes['total_acidentes'],
        "reclamacoes" => $reclamacoes['total_reclamacoes']
    ]);
} else {
    echo json_encode(["status" => "erro", "mensagem" => "Motorista não encontrado."]);
}

$mysqli->close();
?>