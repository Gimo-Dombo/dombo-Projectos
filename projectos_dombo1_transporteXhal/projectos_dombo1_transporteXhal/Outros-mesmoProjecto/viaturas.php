<?php
require_once 'db.php';

function criarViatura($matricula, $cor, $modelo, $rota_id, $proprietario, $nome_motorista, $nome_cobrador, $gps, $categoria, $tipo, $lotacao, $estado) {
    global $mysqli;
    $query = "INSERT INTO viaturas (matricula, cor, modelo, rota_id, proprietario, nome_motorista, nome_cobrador, gps, categoria, tipo, lotacao, estado) VALUES ('$matricula', '$cor', '$modelo', '$rota_id', '$proprietario', '$nome_motorista', '$nome_cobrador', '$gps', '$categoria', '$tipo', '$lotacao', '$estado')";
    return $mysqli->query($query);
}

function obterViaturas() {
    global $mysqli;
    $query = "SELECT * FROM viaturas";
    return $mysqli->query($query);
}
?>
