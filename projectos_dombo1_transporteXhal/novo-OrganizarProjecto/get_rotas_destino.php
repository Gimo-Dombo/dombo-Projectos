<?php
require_once 'database.php';

if (isset($_GET['rota_partida_id']) && is_numeric($_GET['rota_partida_id'])) {
    $rotaPartidaId = $_GET['rota_partida_id'];

    // Consulta para obter as rotas de destino baseadas na rota de partida selecionada
    $sql = "SELECT id, ponto_destino FROM rota WHERE ponto_partida_id = '$rotaPartidaId'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Erro ao buscar rotas de destino: " . mysqli_error($conn));
    }

    $rotas = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rotas[] = $row;
    }

    // Verificando se há rotas e retornando o resultado
    if (empty($rotas)) {
        echo json_encode(['message' => 'Nenhuma rota de destino encontrada']);
    } else {
        echo json_encode($rotas);
    }
}
?>
