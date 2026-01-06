<?php
include 'database.php';

if (isset($_GET['viatura_id'])) {
    $viaturaId = intval($_GET['viatura_id']);

    // Consulta os dados da viatura e a rota associada (pela coluna rota.veiculo_id)
    $sql = "
        SELECT 
            v.id AS viatura_id,
            v.matricula,
            v.tipo_veiculo,
            v.cobrador_id,
            v.motorista_id,
            r.id AS rota_id,
            r.nome_rota,
            r.ponto_partida,
            r.ponto_destino
        FROM viaturas v
        LEFT JOIN rota r ON r.veiculo_id = v.id
        WHERE v.id = $viaturaId
          AND v.disponiveis = '1'
        LIMIT 1
    ";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        // Buscar nome do cobrador (na tabela usuários) se houver
        $cobrador_nome = '';
        if (!empty($row['cobrador_id'])) {
            $id_cobrador = intval($row['cobrador_id']);
            $sqlCobrador = "SELECT nome FROM usuarios WHERE id = $id_cobrador AND tipo_usuario = 'cobrador' LIMIT 1";
            $resultCobrador = $conn->query($sqlCobrador);
            if ($resultCobrador && $rowCobrador = $resultCobrador->fetch_assoc()) {
                $cobrador_nome = $rowCobrador['nome'];
            }
        }
        // Buscar nome do motorista (através da tabela motoristas e, em seguida, na tabela usuários)
        $motorista_nome = '';
        if (!empty($row['motorista_id'])) {
            $id_motorista = intval($row['motorista_id']);
            $sqlMotorista = "SELECT u.nome 
                             FROM motoristas m 
                             JOIN usuarios u ON m.usuario_id = u.id 
                             WHERE m.viatura_id = $viaturaId 
                             LIMIT 1";
            $resultMotorista = $conn->query($sqlMotorista);
            if ($resultMotorista && $rowMotorista = $resultMotorista->fetch_assoc()) {
                $motorista_nome = $rowMotorista['nome'];
            }
        }
        $row['cobrador_nome'] = $cobrador_nome;
        $row['motorista_nome'] = $motorista_nome;
        header('Content-Type: application/json');
        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(['erro' => 'Nenhum registro encontrado']);
    }
}
?>

