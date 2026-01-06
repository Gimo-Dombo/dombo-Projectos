<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $proprietario_email = $_POST['email'];
    $modelo = $mysqli->real_escape_string($_POST['modelo']);
    $matricula = $mysqli->real_escape_string($_POST['matricula']);
    $cor = $mysqli->real_escape_string($_POST['cor']);
    $ano_fabrico = (int)$_POST['ano_fabrico'];
    $tipo_veiculo = $mysqli->real_escape_string($_POST['tipo_veiculo']);
    $cor_faixa = $mysqli->real_escape_string($_POST['cor_faixa']);
    $rota_partida = $mysqli->real_escape_string($_POST['rota_partida']);
    $rota_destino = $mysqli->real_escape_string($_POST['rota_destino']);
    $pontos_atuacao = $mysqli->real_escape_string($_POST['pontos_atuacao']);

    $query = "INSERT INTO viaturas (proprietario_email, modelo, matricula, cor, ano_fabrico, tipo_veiculo, cor_faixa, rota_partida, rota_destino, pontos_atuacao)
              VALUES ('$proprietario_email', '$modelo', '$matricula', '$cor', $ano_fabrico, '$tipo_veiculo', '$cor_faixa', '$rota_partida', '$rota_destino', '$pontos_atuacao')";

    if ($mysqli->query($query) === TRUE) {
        echo "Viatura cadastrada com sucesso!";
    } else {
        echo "Erro ao cadastrar viatura: " . $mysqli->error;
    }

    $mysqli->close();
} else {
    echo "Método inválido.";
}
?>
