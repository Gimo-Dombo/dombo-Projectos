<?php
session_start();
//include 'conexao.php';
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php
include __DIR__ . '/../acesso.php'; // Adjusted path to conexao.php
//include 'acesso.php';
verificar_acesso(['patrao']);

// Verifica e sanitiza o ID do usuário
$uid = (int)$_SESSION['usuario_id'];
$user = $mysqli->query("SELECT * FROM usuarios WHERE id = $uid")->fetch_assoc();

/**
 * Funções auxiliares (mantidas como no original mas com pequenas melhorias)
 */
function calcularHorasTrabalhadas($entrada, $saida) {
    if (empty($entrada) || empty($saida)) return '00:00';
    
    $entrada = new DateTime($entrada);
    $saida = new DateTime($saida);
    $intervalo = $entrada->diff($saida);
    return $intervalo->format('%H:%I');
}

function calcularPeriodoProbatorio($dataAdmissao) {
    if (empty($dataAdmissao)) return false;
    
    $dataAdmissao = new DateTime($dataAdmissao);
    $hoje = new DateTime();
    return $dataAdmissao->diff($hoje)->days <= 90;
}

// Inicializa estatísticas
$estatisticas = [
    'dias_presentes' => 0,
    'horas_totais' => 0,
    'horas_extra' => 0,
    'dias_falta' => 0,
    'dias_atraso' => 0
];

$mes_atual = date('m');
$ano_atual = date('Y');

// Consulta funcionários com faltas (usando escape para segurança)
$mes_escaped = $mysqli->real_escape_string($mes_atual);
$ano_escaped = $mysqli->real_escape_string($ano_atual);
$sql_faltas = "
    SELECT u.nome, COUNT(*) AS total_faltas
    FROM presencas p
    JOIN usuarios u ON p.id_funcionario = u.id
    WHERE p.status = 'falta'
    AND MONTH(p.data) = '$mes_escaped' 
    AND YEAR(p.data) = '$ano_escaped'
    GROUP BY p.id_funcionario
    HAVING total_faltas >= 3
";

$res_faltas = $mysqli->query($sql_faltas);
$funcionarios_faltas = [];
while ($row = $res_faltas->fetch_assoc()) {
    $funcionarios_faltas[] = [
        'nome' => htmlspecialchars($row['nome']),
        'total_faltas' => (int)$row['total_faltas']
    ];
}

// Processa seleção de funcionário
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['funcionario_id'])) {
    $funcionario_id = (int)$_POST['funcionario_id'];
    $funcionario = $mysqli->query("SELECT * FROM usuarios WHERE id = $funcionario_id")->fetch_assoc();

    if ($funcionario) {
        // Consulta presenças do mês
        $sql_pres = "
            SELECT * FROM presencas 
            WHERE funcionario_id = $funcionario_id 
            AND MONTH(data) = $mes_atual
            AND YEAR(data) = $ano_atual
        ";
        $res_pres = $mysqli->query($sql_pres);

        while ($p = $res_pres->fetch_assoc()) {
            if (!empty($p['hora_entrada']) && !empty($p['hora_saida'])) {
                $horas = calcularHorasTrabalhadas($p['hora_entrada'], $p['hora_saida']);
                list($h, $m) = explode(':', $horas);
                $horas_dec = $h + ($m / 60);
                
                $estatisticas['horas_totais'] += $horas_dec;
                if ($horas_dec > 9) $estatisticas['horas_extra'] += ($horas_dec - 9);
                $estatisticas['dias_presentes']++;
            } else {
                if ($p['tipo'] == 'falta') $estatisticas['dias_falta']++;
                if ($p['tipo'] == 'atraso') $estatisticas['dias_atraso']++;
            }
        }

        // Calcula totais (simplificado para exemplo)
        $horas_trabalhadas_mes = $estatisticas['horas_totais'];
        $periodo_probatorio = calcularPeriodoProbatorio($funcionario['data_admissao'] ?? null);
    }
}

// Carrega configurações do sistema
$config = $mysqli->query("SELECT * FROM config_sistema LIMIT 1")->fetch_assoc();
if (!$config) {
    $config = [
        'valor_hora_extra' => 50,
        'entrada' => '07:30', 'saida' => '17:00',
        'manha_inicio' => '07:30', 'manha_fim' => '12:00',
        'tarde_inicio' => '12:01', 'tarde_fim' => '16:30'
    ];
}

// Processa atualização de configurações
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['salvar_config'])) {
    // Sanitiza entradas
    $vhe = (float)($_POST['valor_hora_extra'] ?? $config['valor_hora_extra']);
    $ent = $mysqli->real_escape_string($_POST['entrada'] ?? $config['entrada']);
    $sai = $mysqli->real_escape_string($_POST['saida'] ?? $config['saida']);
    $mi  = $mysqli->real_escape_string($_POST['manha_inicio'] ?? $config['manha_inicio']);
    $mf  = $mysqli->real_escape_string($_POST['manha_fim'] ?? $config['manha_fim']);
    $ti  = $mysqli->real_escape_string($_POST['tarde_inicio'] ?? $config['tarde_inicio']);
    $tf  = $mysqli->real_escape_string($_POST['tarde_fim'] ?? $config['tarde_fim']);

    // Verifica se já existe configuração
    $exists = $mysqli->query("SELECT id FROM config_sistema LIMIT 1")->num_rows > 0;

    if ($exists) {
        $mysqli->query("
            UPDATE config_sistema SET 
                valor_hora_extra = $vhe, 
                entrada = '$ent', saida = '$sai', 
                manha_inicio = '$mi', manha_fim = '$mf', 
                tarde_inicio = '$ti', tarde_fim = '$tf'
        ");
    } else {
        $mysqli->query("
            INSERT INTO config_sistema (
                valor_hora_extra, entrada, saida, 
                manha_inicio, manha_fim, 
                tarde_inicio, tarde_fim
            ) VALUES (
                $vhe, '$ent', '$sai', 
                '$mi', '$mf', 
                '$ti', '$tf'
            )
        ");
    }

    header("Location: dashboard_patrao2.php?status=config_salva");
    exit;
}
?>