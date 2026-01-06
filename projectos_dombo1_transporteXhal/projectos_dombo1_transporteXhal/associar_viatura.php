<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_associacao = $_POST['tipo_associacao'];
    $usuario_id = $_POST['usuario_id'];
    $viatura_id = $_POST['viatura_id'];

    if ($tipo_associacao == 'motorista') {
        $query = "UPDATE motoristas SET viatura_id = '$viatura_id' WHERE usuario_id = '$usuario_id'";
    } else if ($tipo_associacao == 'cobrador') {
        $query = "UPDATE cobradores SET viatura_id = '$viatura_id' WHERE usuario_id = '$usuario_id'";
    }

    if ($conn->query($query) === TRUE) {
        echo ucfirst($tipo_associacao) . " associado à viatura com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
