<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['patrao']);

// Definir o início e o fim do mês atual
$inicio_mes = date('Y-m-01'); // Primeiro dia do mês
$fim_mes = date('Y-m-t'); // Último dia do mês

// Função para formatar segundos em horas
function segundos_para_horas($segundos) {
    return gmdate("H:i:s", $segundos);
}

// Total de Horas Trabalhadas no Mês Atual por Funcionário
$query_total_horas = "
    SELECT u.nome, SUM(TIMESTAMPDIFF(SECOND, p.hora_entrada, p.hora_saida)) AS total_segundos
    FROM presencas p
    JOIN usuarios u ON p.funcionario_id = u.id
    WHERE p.hora_entrada BETWEEN '$inicio_mes' AND '$fim_mes'
    GROUP BY p.funcionario_id
";
$resultado_total_horas = $mysqli->query($query_total_horas);

// Ranking dos Mais Assíduos
$query_ranking = "
    SELECT u.nome, SUM(TIMESTAMPDIFF(SECOND, p.hora_entrada, p.hora_saida)) AS total_segundos
    FROM presencas p
    JOIN usuarios u ON p.funcionario_id = u.id
    WHERE p.hora_entrada BETWEEN '$inicio_mes' AND '$fim_mes'
    GROUP BY p.funcionario_id
    ORDER BY total_segundos DESC
";
$resultado_ranking = $mysqli->query($query_ranking);

// Alertas de Atrasos ou Faltas
$horario_entrada_padrao = '08:00:00'; // Horário padrão de entrada
$query_alertas = "
    SELECT u.nome, p.hora_entrada, TIMESTAMPDIFF(MINUTE, '$horario_entrada_padrao', p.hora_entrada) AS atraso_minutos
    FROM presencas p
    JOIN usuarios u ON p.funcionario_id = u.id
    WHERE p.hora_entrada BETWEEN '$inicio_mes' AND '$fim_mes'
    AND p.hora_entrada > '$horario_entrada_padrao'
";
$resultado_alertas = $mysqli->query($query_alertas);

// Faltas no Mês
$query_faltas = "
    SELECT u.nome, COUNT(p.id) AS faltas
    FROM usuarios u
    LEFT JOIN presencas p ON u.id = p.funcionario_id
    AND p.hora_entrada BETWEEN '$inicio_mes' AND '$fim_mes'
    WHERE p.id IS NULL
    GROUP BY u.id
";
$resultado_faltas = $mysqli->query($query_faltas);

// Horas Extras
$query_horas_extras = "
    SELECT u.nome, SUM(TIMESTAMPDIFF(SECOND, p.hora_entrada, p.hora_saida) - (TIMESTAMPDIFF(SECOND, '$horario_entrada_padrao', '17:00:00'))) AS extras_segundos
    FROM presencas p
    JOIN usuarios u ON p.funcionario_id = u.id
    WHERE p.hora_entrada BETWEEN '$inicio_mes' AND '$fim_mes'
    GROUP BY p.funcionario_id
    HAVING extras_segundos > 0
";
$resultado_extras = $mysqli->query($query_horas_extras);

// Status de Período Probatório
$query_probatorio = "
    SELECT u.nome, DATEDIFF(NOW(), u.data_admissao) AS dias_admissao
    FROM usuarios u
    WHERE DATEDIFF(NOW(), u.data_admissao) <= 90
";
$resultado_probatorio = $mysqli->query($query_probatorio);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Análises - Sistema de Gestão de Funcionários</title>
    <link rel="stylesheet" href="patrao_estilo.css"> <!-- Inclua o arquivo CSS do seu projeto -->
</head>
<body>
    <div class="container">
        <h1>Painel de Análises</h1>
        
        <!-- Total de Horas Trabalhadas no Mês -->
        <section>
            <h2>Total de Horas Trabalhadas no Mês</h2>
            <?php while ($row = $resultado_total_horas->fetch_assoc()) {
                $total_horas = segundos_para_horas($row['total_segundos']);
                echo "Funcionário: " . $row['nome'] . " - Horas Trabalhadas: " . $total_horas . "<br>";
            } ?>
        </section>

        <!-- Ranking dos Mais Assíduos -->
        <section>
            <h2>Ranking dos Funcionários Mais Assíduos</h2>
            <?php
            $posicao = 1;
            while ($row = $resultado_ranking->fetch_assoc()) {
                $total_horas = segundos_para_horas($row['total_segundos']);
                echo $posicao . ". " . $row['nome'] . " - Horas Trabalhadas: " . $total_horas . "<br>";
                $posicao++;
            }
            ?>
        </section>

        <!-- Alertas de Atrasos -->
        <section>
            <h2>Alertas de Atrasos</h2>
            <?php while ($row = $resultado_alertas->fetch_assoc()) {
                $atraso = $row['atraso_minutos'] . " minutos";
                echo "Funcionário: " . $row['nome'] . " - Atraso: " . $atraso . "<br>";
            } ?>
        </section>

        <!-- Faltas no Mês -->
        <section>
            <h2>Faltas no Mês</h2>
            <?php while ($row = $resultado_faltas->fetch_assoc()) {
                echo "Funcionário: " . $row['nome'] . " - Faltas: " . $row['faltas'] . "<br>";
            } ?>
        </section>

        <!-- Horas Extras -->
        <section>
            <h2>Horas Extras</h2>
            <?php while ($row = $resultado_extras->fetch_assoc()) {
                $horas_extras = segundos_para_horas($row['extras_segundos']);
                echo "Funcionário: " . $row['nome'] . " - Horas Extras: " . $horas_extras . "<br>";
            } ?>
        </section>

        <!-- Status de Período Probatório -->
        <section>
            <h2>Funcionários no Período Probatório</h2>
            <?php while ($row = $resultado_probatorio->fetch_assoc()) {
                echo "Funcionário: " . $row['nome'] . " - Dias desde Admissão: " . $row['dias_admissao'] . "<br>";
            } ?>
        </section>
    </div>
</body>
</html>
