<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturando os dados do formulário
    $proprietario_id = $conn->real_escape_string($_POST['proprietario_id']);
    $matricula = $conn->real_escape_string($_POST['matricula']);
    $modelo = $conn->real_escape_string($_POST['modelo']);
    $ano_fabrico = $conn->real_escape_string($_POST['ano_fabrico']);
    $cor_veiculo = $conn->real_escape_string($_POST['cor_veiculo']);
    $cor_faixa = $conn->real_escape_string($_POST['cor_faixa']);
    $rota_partida = $conn->real_escape_string($_POST['rota_partida']);
    $rota_destino = $conn->real_escape_string($_POST['rota_destino']);
    $capacidade = $conn->real_escape_string($_POST['capacidade']);

    // Consulta SQL para inserir os dados
    $query = "INSERT INTO viaturas 
              (proprietario_id, matricula, modelo, ano_fabrico, cor_veiculo, cor_faixa, rota_partida, rota_destino, capacidade) 
              VALUES ('$proprietario_id', '$matricula', '$modelo', '$ano_fabrico', '$cor_veiculo', '$cor_faixa', '$rota_partida', '$rota_destino', '$capacidade')";

    if ($conn->query($query) === TRUE) {
        echo "Viatura cadastrada com sucesso!";
    } else {
        echo "Erro: " . $conn->error;
    }

    $conn->close();
}
?>
