<?php
header('Content-Type: application/json');

// Configuração da conexão com o banco de dados
include('db.php');

// Verificar o método da requisição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modelo = $_POST['modelo'];
    $matricula = $_POST['matricula'];
    $ano_fabrico = $_POST['ano_fabrico'];
    $tipo_veiculo = $_POST['tipo_veiculo'];
    $cor_faixa = $_POST['cor_faixa'];
    $proprietario_id = $_POST['proprietario_id'];
    $motorista_id = $_POST['motorista_id'];
    $cobrador_id = $_POST['cobrador_id'];

    // Inserir no banco de dados usando mysqli
    $sql = "
        INSERT INTO veiculos (modelo, matricula, ano_fabrico, tipo_veiculo, cor_faixa, proprietario_id, motorista_id, cobrador_id)
        VALUES ('$modelo', '$matricula', '$ano_fabrico', '$tipo_veiculo', '$cor_faixa', $proprietario_id, $motorista_id, $cobrador_id)
    ";

    if ($mysqli->query($sql)) {
        echo json_encode(["status" => "sucesso", "mensagem" => "Veículo registrado com sucesso!"]);
    } else {
        echo json_encode(["status" => "erro", "mensagem" => "Erro ao registrar veículo: " . $mysqli->error]);
    }
} else {
    echo json_encode(["status" => "erro", "mensagem" => "Método HTTP inválido."]);
}

$mysqli->close();
?>