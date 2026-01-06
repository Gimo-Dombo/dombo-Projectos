<?php
require_once 'database.php'; // Conexão ao banco de dados

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obter dados do formulário
    $proprietario_id = $_POST['proprietario_id'];
    $matricula = $_POST['matricula'];
    $modelo = $_POST['modelo'];
    $ano_fabrico = $_POST['ano_fabrico'];
    $cor_veiculo = $_POST['cor_veiculo'];
    $cor_faixa = $_POST['cor_faixa'] ?? null;
    $rota_partida = $_POST['rota_partida'];
    $rota_destino = $_POST['rota_destino'];
    $tipo_veiculo = $_POST['tipo_veiculo'];
    $capacidade = $_POST['capacidade'];

 

    // Inserir dados no banco de dados
    $sql = "
        INSERT INTO viaturas 
        (proprietario_id, matricula, modelo, ano_fabrico, cor_veiculo, cor_faixa, rota_partida, rota_destino, tipo_veiculo, capacidade) 
        VALUES 
        ('$proprietario_id', '$matricula', '$modelo', '$ano_fabrico', '$cor_veiculo', 
        '$cor_faixa', '$rota_partida', '$rota_destino', '$tipo_veiculo', '$capacidade')";

    if ($mysqli->query($sql) === TRUE) {
        echo "Viatura cadastrada com sucesso!";
    } else {
        echo "Erro ao cadastrar viatura: " . $mysqli->error;
    }

    $mysqli->close();
}
?>
