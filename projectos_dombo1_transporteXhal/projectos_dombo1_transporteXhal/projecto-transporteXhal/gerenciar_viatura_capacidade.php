<?php

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'adicionar_viatura') {
    $modelo = $_POST['modelo'];
    $tipo = $_POST['tipo'];

    // Capacidade máxima com base no tipo de viatura
    $capacidades = [
        'mini_bus' => 20,
        'coaster' => 35,
        'machibombo' => 60,
        'carro_particular' => 12
    ];
    $capacidade_maxima = $capacidades[$tipo] ?? 0;

    if ($capacidade_maxima === 0) {
        echo json_encode(["status" => "erro", "message" => "Tipo de viatura inválido!"]);
        exit;
    }

    $sql = "INSERT INTO viaturas (modelo, tipo, capacidade_maxima) VALUES ('$modelo', '$tipo', '$capacidade_maxima')";

    if (mysqli_query($mysqli, $sql)) {
        echo json_encode(["status" => "sucesso", "message" => "Viatura adicionada com sucesso!"]);
    } else {
        echo json_encode(["status" => "erro", "message" => "Erro ao adicionar viatura: " . mysqli_error($mysqli)]);
    }
    exit;
}

?>