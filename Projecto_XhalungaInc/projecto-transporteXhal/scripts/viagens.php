<?php
require_once 'database.php';

function criarViagem($viatura_id, $motorista_id, $cobrador_id, $hora_partida, $hora_destino, $tempo_viagem, $tipo_viatura, $numero_passageiros, $lotacao, $estado_viatura, $condicao_estrada, $comportamento_cobrador, $intervencao_policia, $comportamento_policia, $comportamento_motorista, $tempo_intervencao, $avaliacao_motorista, $avaliacao_cobrador, $recomendacao_viatura) {
    global $conn;
    $query = "INSERT INTO viagens (viatura_id, motorista_id, cobrador_id, hora_partida, hora_destino, tempo_viagem, tipo_viatura, numero_passageiros, lotacao, estado_viatura, condicao_estrada, comportamento_cobrador, intervencao_policia, comportamento_policia, comportamento_motorista, tempo_intervencao, avaliacao_motorista, avaliacao_cobrador, recomendacao_viatura) VALUES ('$viatura_id', '$motorista_id', '$cobrador_id', '$hora_partida', '$hora_destino', '$tempo_viagem', '$tipo_viatura', '$numero_passageiros', '$lotacao', '$estado_viatura', '$condicao_estrada', '$comportamento_cobrador', '$intervencao_policia', '$comportamento_policia', '$comportamento_motorista', '$tempo_intervencao', '$avaliacao_motorista', '$avaliacao_cobrador', '$recomendacao_viatura')";
    return $conn->query($query);
}


function obterViagens() {
    global $conn;
    $query = "SELECT v.id, vi.matricula AS viatura, m.nome AS motorista, c.nome AS cobrador, v.hora_partida, v.hora_destino, v.tempo_viagem
              FROM viagens v
              JOIN viaturas vi ON v.viatura_id = vi.id
              JOIN motoristas m ON v.motorista_id = m.id
              JOIN cobradores c ON v.cobrador_id = c.id";
    return $conn->query($query);
}

?>
