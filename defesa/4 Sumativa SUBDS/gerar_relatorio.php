<?php
// Gerar relatório de atendimentos
if (isset($_GET['data_inicio']) && isset($_GET['data_fim'])) {
    $inicio = $_GET['data_inicio'];
    $fim = $_GET['data_fim'];

    // Contar total de atendimentos e divididos por tipo de serviço
    $query = "SELECT 
                COUNT(*) AS total_atendimentos,
                SUM(CASE WHEN tipo_servico = 'atendimento' THEN 1 ELSE 0 END) AS atendimentos,
                SUM(CASE WHEN tipo_servico = 'deposito' THEN 1 ELSE 0 END) AS depositos
              FROM historico_atendimentos
              WHERE data_atendimento BETWEEN '$inicio' AND '$fim'";
    $result = $mysql->query($query);
    $row = $result->fetch_assoc();

    echo "<p>Total de Atendimentos: {$row['total_atendimentos']}</p>";
    echo "<p>Atendimentos: {$row['atendimentos']}</p>";
    echo "<p>Depósitos: {$row['depositos']}</p>";
}
?>
