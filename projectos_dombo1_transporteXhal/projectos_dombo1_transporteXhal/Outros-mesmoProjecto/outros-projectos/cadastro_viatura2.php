
<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $proprietario_id = $_POST['proprietario_id'];
    $matricula = $_POST['matricula'];
    $modelo = $_POST['modelo'];
    $capacidade = $_POST['capacidade'];
    $ano_fabrico = $_POST['ano_fabrico'];
    $rota_destino = $_POST['rota_destino'];
    $rota_partida = $_POST['rota_partida'];
    $cor_faixa = $_POST['cor_faixa'];
    $tipo_viatura = $_POST['tipo_veiculo'];



    $query = "INSERT INTO viaturas (proprietario_id, matricula, modelo, capacidade, ano_fabrico, rota_destino, rota_partida, cor_faixa, tipo_veiculo) VALUES ('$proprietario_id', '$matricula', '$modelo', '$capacidade', '$cor_faixa', '$ano_fabrico', '$rota_destino', '$tipo_viatura', '$rota_partida')";

    if ($conn->query($query) === TRUE) {
        echo "Viatura cadastrada com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
