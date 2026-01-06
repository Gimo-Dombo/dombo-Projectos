<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['patrao']);

$uid = (int)$_SESSION['usuario_id'];
$res = $mysqli->query("SELECT * FROM usuarios WHERE id = $uid");
$user = $res->fetch_assoc();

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
    $intervalo = $dataAdmissao->diff($hoje);
    return $intervalo->days <= 90;
}

$estatisticas = [
  'dias_presentes' => 0,
  'horas_totais' => 0,
  'horas_extra' => 0,
  'dias_falta' => 0,
  'dias_atraso' => 0
];

$res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
$mes_atual = date('m');
$ano_atual = date('Y');

$sql_faltas = "
    SELECT u.nome, COUNT(*) AS total_faltas
    FROM presencas p
    JOIN usuarios u ON p.funcionario_id = u.id
    WHERE p.status = 'falta'
    AND MONTH(p.data) = $mes_atual AND YEAR(p.data) = $ano_atual
    GROUP BY p.funcionario_id
    HAVING total_faltas >= 3
";

$res_faltas = $mysqli->query($sql_faltas);
$funcionarios_faltas = [];
while ($row = $res_faltas->fetch_assoc()) {
    $funcionarios_faltas[] = [
        'nome' => $row['nome'],
        'total_faltas' => $row['total_faltas']
    ];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['funcionario_id'])) {
    $funcionario_id = (int) $_POST['funcionario_id'];
    $res = $mysqli->query("SELECT * FROM usuarios WHERE id = $funcionario_id");
    $funcionario = $res->fetch_assoc();

    $res_pres = $mysqli->query("
        SELECT * FROM presencas 
        WHERE funcionario_id = $funcionario_id 
        AND MONTH(data) = $mes_atual
        AND YEAR(data) = $ano_atual
    ");

    while ($p = $res_pres->fetch_assoc()) {
        if ($p['hora_entrada'] && $p['hora_saida']) {
            $entrada = new DateTime($p['hora_entrada']);
            $saida = new DateTime($p['hora_saida']);
            $interval = $entrada->diff($saida);
            $horas = $interval->h + $interval->i / 60;
            $estatisticas['horas_totais'] += $horas;

            if ($horas > 9) $estatisticas['horas_extra'] += ($horas - 9);
            $estatisticas['dias_presentes']++;
        } else {
            if ($p['tipo'] == 'falta') $estatisticas['dias_falta']++;
            if ($p['tipo'] == 'atraso') $estatisticas['dias_atraso']++;
        }
    }

    $horas_trabalhadas_mes = calcularHorasTrabalhadas($config['entrada'], $config['saida']);
    $horas_trabalhadas_6meses = $horas_trabalhadas_mes; // substituir
    $horas_trabalhadas_ano = $horas_trabalhadas_mes; // substituir
    $periodo_probatorio = calcularPeriodoProbatorio($funcionario['data_admissao'] ?? null);
}

$res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
$config = $res->fetch_assoc() ?: [
    'valor_hora_extra' => 50,
    'entrada' => '07:30', 'saida' => '17:00',
    'manha_inicio' => '07:30', 'manha_fim' => '12:00',
    'tarde_inicio' => '12:01', 'tarde_fim' => '16:30'
];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['salvar_config'])) {
    $vhe = isset($_POST['valor_hora_extra']) ? (float) $_POST['valor_hora_extra'] : 50;
    $ent = $mysqli->real_escape_string($_POST['entrada'] ?? $config['entrada']);
    $sai = $mysqli->real_escape_string($_POST['saida'] ?? $config['saida']);
    $mi  = $mysqli->real_escape_string($_POST['manha_inicio'] ?? $config['manha_inicio']);
    $mf  = $mysqli->real_escape_string($_POST['manha_fim'] ?? $config['manha_fim']);
    $ti  = $mysqli->real_escape_string($_POST['tarde_inicio'] ?? $config['tarde_inicio']);
    $tf  = $mysqli->real_escape_string($_POST['tarde_fim'] ?? $config['tarde_fim']);

    $res_conf = $mysqli->query("SELECT id FROM config_sistema LIMIT 1");

    if ($res_conf->num_rows > 0) {
        $mysqli->query("UPDATE config_sistema SET valor_hora_extra = $vhe, entrada = '$ent', saida = '$sai', manha_inicio = '$mi', manha_fim = '$mf', tarde_inicio = '$ti', tarde_fim = '$tf'");
    } else {
        $mysqli->query("INSERT INTO config_sistema (valor_hora_extra, entrada, saida, manha_inicio, manha_fim, tarde_inicio, tarde_fim) VALUES ($vhe, '$ent', '$sai', '$mi', '$mf', '$ti', '$tf')");
    }

    header("Location: dashboard_patrao2.php?status=config_salva");
    exit;
}
?>
