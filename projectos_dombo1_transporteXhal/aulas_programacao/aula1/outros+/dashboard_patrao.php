<?php
session_start();
include 'php/conexao.php';
//include 'acesso.php';
//verificar_acesso(['patrao']);

$uid = (int)$_SESSION['usuario_id'];
$res = $mysqli->query("SELECT * FROM usuarios WHERE id = $uid");
$user = $res->fetch_assoc();

// Funções
function calcularHorasTrabalhadas($entrada, $saida) {
    $entrada = new DateTime($entrada);
    $saida = new DateTime($saida);
    $intervalo = $entrada->diff($saida);
    return $intervalo->format('%H:%I');
}

function calcularPeriodoProbatorio($dataAdmissao) {
    if (!$dataAdmissao) return false;
    $dataAdmissao = new DateTime($dataAdmissao);
    $hoje = new DateTime();
    return $dataAdmissao->diff($hoje)->days <= 90;
}

// Carregar configuração
$res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
$config = $res->fetch_assoc() ?: [
    'valor_hora_extra' => 50,
    'entrada' => '07:30', 'saida' => '17:00',
    'manha_inicio' => '07:30', 'manha_fim' => '12:00',
    'tarde_inicio' => '12:01', 'tarde_fim' => '16:30'
];

// Gráfico: Horas por dia
$grafico_labels = [];
$grafico_dados = [];
$resGrafico = $mysqli->query("
    SELECT DATE(data) as dia, 
           SUM(TIMESTAMPDIFF(MINUTE, hora_entrada, hora_saida))/60 AS horas
    FROM presencas
    WHERE hora_entrada IS NOT NULL AND hora_saida IS NOT NULL
    GROUP BY dia ORDER BY dia DESC LIMIT 7
");
while ($row = $resGrafico->fetch_assoc()) {
    $grafico_labels[] = date('d/m', strtotime($row['dia']));
    $grafico_dados[] = round($row['horas'], 2);
}
$grafico_labels = array_reverse($grafico_labels);
$grafico_dados = array_reverse($grafico_dados);

// Histórico de presenças
$funcionarios = $mysqli->query("SELECT id, nome FROM usuarios WHERE cargo IN ('gerente','funcionario-plus','funcionario-balcao','funcionario-interacao')");
$filtro_funcionario = $_GET['funcionario_id'] ?? '';
$filtro_data = $_GET['data'] ?? '';
$query = "SELECT p.*, u.nome FROM presencas p JOIN usuarios u ON p.id_funcionario = u.id WHERE 1=1";
if ($filtro_funcionario) $query .= " AND funcionario_id = " . (int)$filtro_funcionario;
if ($filtro_data) $query .= " AND data = '" . $mysqli->real_escape_string($filtro_data) . "'";
$query .= " ORDER BY data DESC";
$resultado = $mysqli->query($query);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Dashboard do Patrão</title>
    <link rel="stylesheet" href="estiloProf2c.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- <style>
        body { font-family: Arial; margin: 20px; }
        .grafico-container { width: 80%; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px; border: 1px solid #ccc; text-align: center; }
        form { margin-top: 20px; }
    </style>  -->
</head>
<body>
    <h1>Bem-vindo, <?= htmlspecialchars($user['nome']) ?></h1>

    <!-- Gráfico -->
    <div class="grafico-container">
        <h2>Horas Trabalhadas nos Últimos 7 Dias</h2>
        <canvas id="graficoHoras" height="100"></canvas>
    </div>
    <script>
        const ctx = document.getElementById('graficoHoras').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($grafico_labels) ?>,
                datasets: [{
                    label: 'Horas Trabalhadas',
                    data: <?= json_encode($grafico_dados) ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.6)'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Horas' } }
                }
            }
        });
    </script>

    <!-- Histórico de Presenças -->
    <h2>Histórico de Presenças</h2>
    <form method="get">
        <label>Funcionário:
            <select name="funcionario_id">
                <option value="">Todos</option>
                <?php while($f = $funcionarios->fetch_assoc()): ?>
                    <option value="<?= $f['id'] ?>" <?= $filtro_funcionario == $f['id'] ? 'selected' : '' ?>>
                        <?= $f['nome'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </label>
        <label>Data:
            <input type="date" name="data" value="<?= htmlspecialchars($filtro_data) ?>">
        </label>
        <button type="submit">Filtrar</button>
    </form>

    <table>
        <tr>
            <th>Data</th>
            <th>Funcionário</th>
            <th>Entrada</th>
            <th>Saída</th>
            <th>Tipo</th>
        </tr>
        <?php while ($linha = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($linha['data'])) ?></td>
                <td><?= htmlspecialchars($linha['nome']) ?></td>
                <td><?= $linha['hora_entrada'] ?: '-' ?></td>
                <td><?= $linha['hora_saida'] ?: '-' ?></td>
                <td><?= ucfirst($linha['tipo'] ?? 'normal') ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
