<?php
header('Content-Type: application/json');
session_start();

// Verificar se o usuário está logado
/*if (!isset($_SESSION['username']) || $_SESSION['tipo_usuario'] !== 'cobrador') {
    echo json_encode(["status" => "erro", "mensagem" => "Acesso negado."]);
    exit();
}
*/

include('db.php');

// Obter o ID do cobrador logado
$username = $_SESSION['username'];
$sql_cobrador = "SELECT * FROM cobradores WHERE username = '$username'";
$result_cobrador = $mysqli->query($sql_cobrador);

if ($result_cobrador->num_rows > 0) {
    $cobrador = $result_cobrador->fetch_assoc();

    // Buscar informações adicionais
    $veiculo_id = $cobrador['veiculo_id'];
    $sql_veiculo = "SELECT * FROM veiculos WHERE id = $veiculo_id";
    $result_veiculo = $mysqli->query($sql_veiculo);
    $veiculo = $result_veiculo->fetch_assoc();

    $motorista_id = $veiculo['motorista_id'];
    $sql_motorista = "SELECT * FROM motoristas WHERE id = $motorista_id";
    $result_motorista = $mysqli->query($sql_motorista);
    $motorista = $result_motorista->fetch_assoc();

    $proprietario_id = $veiculo['proprietario_id'];
    $sql_proprietario = "SELECT * FROM proprietarios WHERE id = $proprietario_id";
    $result_proprietario = $mysqli->query($sql_proprietario);
    $proprietario = $result_proprietario->fetch_assoc();

    // Número de reclamações associadas ao cobrador
    $sql_reclamacoes = "SELECT COUNT(*) AS total_reclamacoes FROM reclamacoes WHERE cobrador_id = " . $cobrador['id'];
    $result_reclamacoes = $mysqli->query($sql_reclamacoes);
    $reclamacoes = $result_reclamacoes->fetch_assoc();

    echo json_encode([
        "status" => "sucesso",
        "cobrador" => $cobrador,
        "veiculo" => $veiculo,
        "motorista" => $motorista,
        "proprietario" => $proprietario,
        "reclamacoes" => $reclamacoes['total_reclamacoes']
    ]);
} else {
    echo json_encode(["status" => "erro", "mensagem" => "Cobrador não encontrado."]);
}

$mysqli->close();
?>