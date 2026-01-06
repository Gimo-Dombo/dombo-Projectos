<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_associacao = $_POST['tipo_associacao'];
    $usuario_id = $_POST['usuario_id'];
    $viatura_id = $_POST['viatura_id'];
    $proprietario_id = $_POST['proprietario_id'];

    $query = "INSERT INTO notificacoes (tipo_associacao, usuario_id, viatura_id, proprietario_id) VALUES ('$tipo_associacao', '$usuario_id', '$viatura_id', '$proprietario_id')";

    if ($conn->query($query) === TRUE) {
        echo "Notificação enviada com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
