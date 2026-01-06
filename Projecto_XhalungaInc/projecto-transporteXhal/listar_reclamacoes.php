<?php
header('Content-Type: application/json');
session_start();

// Verificar se o usuário é admin
if (!isset($_SESSION['username']) || $_SESSION['tipo_usuario'] !== 'admin') {
    echo json_encode(["status" => "erro", "mensagem" => "Acesso negado."]);
    exit();
}

include('db.php');

$sql_reclamacoes = "SELECT r.id, r.data, r.descricao, p.nome AS passageiro, m.nome AS motorista
                    FROM reclamacoes r
                    JOIN passageiros p ON r.passageiro_id = p.id
                    JOIN motoristas m ON r.motorista_id = m.id
                    ORDER BY r.data DESC";
$result_reclamacoes = $mysqli->query($sql_reclamacoes);

$reclamacoes = [];
while ($row = $result_reclamacoes->fetch_assoc()) {
    $reclamacoes[] = $row;
}

echo json_encode(["status" => "sucesso", "reclamacoes" => $reclamacoes]);

$mysqli->close();
?>