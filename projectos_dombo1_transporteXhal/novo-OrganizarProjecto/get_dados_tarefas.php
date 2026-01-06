<?php
include 'database.php';

if (isset($_GET['viatura_id'])) {
    $viaturaId = intval($_GET['viatura_id']);

    /*  
        Consulta para buscar a associação registrada na tabela tarefas para a viatura.
        Aqui assumimos que há no mínimo um registro na tabela tarefas para a viatura escolhida.
        Se houver mais de um, poderá ser necessário definir critérios (por data, status, etc.).
    */
    $sql = "
        SELECT 
            t.id AS tarefa_id,
            t.usuario_id,
            t.viatura_id,
            t.rota_id,
            t.rota AS rota_completa,
            t.data_viagem,
            t.hora_inicio,
            t.hora_fim
        FROM tarefas t
        WHERE t.viatura_id = $viaturaId
        ORDER BY t.criado_em DESC
        LIMIT 1
    ";
    $result = $conn->query($sql);
    
    if ($result && $row = $result->fetch_assoc()) {
        // Buscar dados complementares:
        // Nome do motorista
        $motorista_nome = '';
        if (!empty($row['usuario_id'])) {
            $id_motorista = intval($row['usuario_id']);
            $sqlMotorista = "SELECT nome FROM usuarios WHERE id = $id_motorista AND tipo_usuario = 'motorista' LIMIT 1";
            $resMotorista = $conn->query($sqlMotorista);
            if ($resMotorista && $motorista = $resMotorista->fetch_assoc()) {
                $motorista_nome = $motorista['nome'];
            }
        }
        // Buscar a rota: Se houver rota registrada em tarefas, pode-se tentar complementar os dados com a tabela rota
        $nome_rota = $ponto_partida = $ponto_destino = '';
        if (!empty($row['rota_id'])) {
            $id_rota = intval($row['rota_id']);
            $sqlRota = "SELECT nome_rota, ponto_partida, ponto_destino FROM rota WHERE id = $id_rota LIMIT 1";
            $resRota = $conn->query($sqlRota);
            if ($resRota && $rota = $resRota->fetch_assoc()) {
                $nome_rota = $rota['nome_rota'];
                $ponto_partida = $rota['ponto_partida'];
                $ponto_destino = $rota['ponto_destino'];
            }
        }
        // Buscar o cobrador: Verificando a viatura para obter o cobrador associado
        $cobrador_nome = '';
        $sqlCobrador = "SELECT cobrador_id FROM viaturas WHERE id = $viaturaId LIMIT 1";
        $resCobrador = $conn->query($sqlCobrador);
        if ($resCobrador && $viatura = $resCobrador->fetch_assoc() && !empty($viatura['cobrador_id'])) {
            $id_cobrador = intval($viatura['cobrador_id']);
            $sqlBuscaCobrador = "SELECT nome FROM usuarios WHERE id = $id_cobrador AND tipo_usuario = 'cobrador' LIMIT 1";
            $resBuscaCobrador = $conn->query($sqlBuscaCobrador);
            if ($resBuscaCobrador && $cobrador = $resBuscaCobrador->fetch_assoc()) {
                $cobrador_nome = $cobrador['nome'];
            }
        }
        
        $row['motorista_nome'] = $motorista_nome;
        $row['nome_rota'] = $nome_rota;
        $row['ponto_partida'] = $ponto_partida;
        $row['ponto_destino'] = $ponto_destino;
        $row['cobrador_nome'] = $cobrador_nome;
        
        header('Content-Type: application/json');
        echo json_encode($row);
    } else {
        // Se não houver associação registrada, retornamos um objeto vazio
        header('Content-Type: application/json');
        echo json_encode([]);
    }
}
?>
