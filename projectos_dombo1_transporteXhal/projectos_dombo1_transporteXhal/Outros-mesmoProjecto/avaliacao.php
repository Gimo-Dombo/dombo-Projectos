<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'avaliar') {
    $usuario_id = $_POST['usuario_id'];
    $viatura_id = $_POST['viatura_id'];
    $motorista_id = $_POST['motorista_id'];
    $nota = $_POST['nota'];
    $comentario = $_POST['comentario'];

    $sql = "INSERT INTO avaliacoes (usuario_id, viatura_id, motorista_id, nota, comentario) 
            VALUES ('$usuario_id', '$viatura_id', '$motorista_id', '$nota', '$comentario')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "sucesso", "message" => "Avaliação registrada com sucesso!"]);
    } else {
        echo json_encode(["status" => "erro", "message" => "Erro ao registrar avaliação: " . mysqli_error($conn)]);
    }
    exit;
}


?>