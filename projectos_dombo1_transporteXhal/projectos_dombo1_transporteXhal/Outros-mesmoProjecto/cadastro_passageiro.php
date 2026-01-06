<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_POST['usuario_id'];
    $rota_id = $_POST['rota_id'];
    $nova_rota = $_POST['nova_rota'];

    if (!empty($nova_rota)) {
        list($partida, $destino) = explode(' - ', $nova_rota);
        $query = "INSERT INTO rotas (partida, destino) VALUES ('$partida', '$destino')";
        if ($mysqli->query($query) === TRUE) {
            $rota_id = $conn->insert_id;
        } else {
            echo "Erro ao cadastrar nova rota: " . $conn->error;
            exit;
        }
    }

    $query = "INSERT INTO passageiros (usuario_id, rota_id) VALUES ('$usuario_id', '$rota_id')";

    if ($mysqli->query($query) === TRUE) {
        echo "Passageiro cadastrado com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
