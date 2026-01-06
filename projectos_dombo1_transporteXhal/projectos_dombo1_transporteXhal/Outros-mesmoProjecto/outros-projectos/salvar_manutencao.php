<?php
include 'db.php'; // Inclua seu arquivo de conexão com o banco de dados

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $veiculo_id = $_POST['veiculo_id'];
    $descricao = $_POST['descricao'];
    $data_manutencao = $_POST['data_manutencao'];
    $custo = $_POST['custo'];

    // Sanitização dos dados
    $veiculo_id = mysqli_real_escape_string($mysqli, $veiculo_id);
    $descricao = mysqli_real_escape_string($mysqli, $descricao);
    $data_manutencao = mysqli_real_escape_string($mysqli, $data_manutencao);
    $custo = mysqli_real_escape_string($mysqli, $custo);

    // Inserir os dados no banco de dados
    $sql = "INSERT INTO manutencoes (veiculo_id, descricao, data_manutencao, custo) VALUES ('$veiculo_id', '$descricao', '$data_manutencao', '$custo')";

    if (mysqli_query($mysqli, $sql)) {
        echo json_encode(['message' => 'Manutenção registrada com sucesso!']);
    } else {
        echo json_encode(['message' => 'Erro ao registrar manutenção: ' . mysqli_error($mysqli)]);
    }

    // Fechar a conexão
    mysqli_close($mysqli);
}
?>
