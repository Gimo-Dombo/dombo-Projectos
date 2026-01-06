<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_POST['usuario_id'];
    $tipo_avaliacao = $_POST['tipo_avaliacao'];
    $id_avaliado = $_POST['id_avaliado'];
    $nota = $_POST['nota'];
    $comentario = $_POST['comentario'];

    $query = "INSERT INTO avaliacoes (usuario_id, tipo_avaliacao, id_avaliado, nota, comentario) VALUES ('$usuario_id', '$tipo_avaliacao', '$id_avaliado', '$nota', '$comentario')";

    if ($mysqli ->query($query) === TRUE) {
        echo "Avaliação registrada com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
