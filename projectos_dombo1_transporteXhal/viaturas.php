<?php
require_once 'database.php';

function criarViatura($matricula, $cor, $modelo, $rota_id, $proprietario, $nome_motorista, $nome_cobrador, $gps, $categoria, $tipo, $lotacao, $estado) {
    global $conn;
    $query = "INSERT INTO viaturas (matricula, cor, modelo, rota_id, proprietario, nome_motorista, nome_cobrador, gps, categoria, tipo, lotacao, estado) VALUES ('$matricula', '$cor', '$modelo', '$rota_id', '$proprietario', '$nome_motorista', '$nome_cobrador', '$gps', '$categoria', '$tipo', '$lotacao', '$estado')";
    return $conn->query($query);
}

function obterViaturas() {
    global $conn;
    $query = "SELECT * FROM viaturas";
    return $conn->query($query);
}
?>
