<?php
header('Content-Type: application/json');
session_start();

// Verificar se o usuário é admin
if (!isset($_SESSION['username']) || $_SESSION['tipo_usuario'] !== 'admin') {
    echo json_encode(["status" => "erro", "mensagem" => "Acesso negado."]);
    exit();
}

include('db.php');

// Dados estatísticos gerais
$dados = [];

// Contar número de motoristas
$sql_motoristas = "SELECT COUNT(*) AS total FROM motoristas";
$result_motoristas = $mysqli->query($sql_motoristas);
$dados['motoristas'] = $result_motoristas->fetch_assoc()['total'];

// Contar número de cobradores
$sql_cobradores = "SELECT COUNT(*) AS total FROM cobradores";
$result_cobradores = $mysqli->query($sql_cobradores);
$dados['cobradores'] = $result_cobradores->fetch_assoc()['total'];

// Contar número de passageiros
$sql_passageiros = "SELECT COUNT(*) AS total FROM passageiros";
$result_passageiros = $mysqli->query($sql_passageiros);
$dados['passageiros'] = $result_passageiros->fetch_assoc()['total'];

// Contar número de veículos
$sql_veiculos = "SELECT COUNT(*) AS total FROM veiculos";
$result_veiculos = $mysqli->query($sql_veiculos);
$dados['veiculos'] = $result_veiculos->fetch_assoc()['total'];

// Contar reclamações
$sql_reclamacoes = "SELECT COUNT(*) AS total FROM reclamacoes";
$result_reclamacoes = $mysqli->query($sql_reclamacoes);
$dados['reclamacoes'] = $result_reclamacoes->fetch_assoc()['total'];

echo json_encode(["status" => "sucesso", "dados" => $dados]);

$mysqli->close();
?>