<?php
include 'database.php';

if (isset($_GET['viatura_id'])) {
    $viaturaId = intval($_GET['viatura_id']);

    // Consulta para buscar os dados associados à viatura selecionada
    $sql = "
        SELECT 
            v.id AS viatura_id,
            v.matricula,
            v.tipo_veiculo,
            v.cobrador_id,
            v.motorista_id,
            v.estado,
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
        // Buscar nome do cobrador, se houver
        $cobrador_nome = '';
        if (!empty($row['cobrador_id'])) {
            $id_cobrador = intval($row['cobrador_id']);
            $sqlCobrador = "SELECT nome FROM usuarios WHERE id = $id_cobrador AND tipo_usuario = 'cobrador' LIMIT 1";
            $resultCobrador = $conn->query($sqlCobrador);
            if ($resultCobrador && $rowCobrador = $resultCobrador->fetch_assoc()) {
                $cobrador_nome = $rowCobrador['nome'];
            }
        }

        // Buscar nome do motorista, se houver
        $motorista_nome = '';
        if (!empty($row['motorista_id'])) {
            $id_motorista = intval($row['motorista_id']);
            // Aqui consideramos que o motorista pode vir da tabela motoristas ou da tabela usuarios
            // Se os dados do motorista estiverem na tabela motoristas, você pode fazer um join; 
            // neste exemplo, vamos buscar na tabela motoristas e depois pegar o nome de usuário associado na tabela usuarios.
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
