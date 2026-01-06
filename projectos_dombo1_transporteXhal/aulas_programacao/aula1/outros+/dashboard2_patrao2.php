<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['patrao']);

// Obter dados do usuário logado
$uid = (int)$_SESSION['usuario_id'];
$res = $mysqli->query("SELECT * FROM usuarios WHERE id = $uid");
$user = $res->fetch_assoc();

// Função para calcular horas trabalhadas no formato hh:mm
function calcularHorasTrabalhadas($entrada, $saida) {
    $entrada = new DateTime($entrada);
    $saida = new DateTime($saida);
    $intervalo = $entrada->diff($saida);
    return $intervalo->format('%H:%I');
}

// Função para verificar período probatório (90 dias)
function calcularPeriodoProbatorio($dataAdmissao) {
    if (!$dataAdmissao) return false;
    $dataAdmissao = new DateTime($dataAdmissao);
    $hoje = new DateTime();
    $intervalo = $dataAdmissao->diff($hoje);
    return $intervalo->days <= 90;
}

// Carregar configuração do sistema (ou valores padrão)
$res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
$config = $res->fetch_assoc() ?: [
    'valor_hora_extra' => 50,
    'entrada' => '07:30', 'saida' => '17:00',
    'manha_inicio' => '07:30', 'manha_fim' => '12:00',
    'tarde_inicio' => '12:01', 'tarde_fim' => '16:30'
];

// Processar seleção de funcionário para exibição
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['funcionario_id'])) {
    $funcionario_id = (int) $_POST['funcionario_id'];
    $res = $mysqli->query("SELECT * FROM usuarios WHERE id = $funcionario_id");
    $funcionario = $res->fetch_assoc();

    if ($funcionario) {
        $horas_trabalhadas_mes = calcularHorasTrabalhadas($config['entrada'], $config['saida']);
        $horas_trabalhadas_6meses = $horas_trabalhadas_mes; // Lógica real deveria usar datas
        $horas_trabalhadas_ano = $horas_trabalhadas_mes;    // Idem
        $periodo_probatorio = calcularPeriodoProbatorio($funcionario['data_admissao'] ?? null);
    }
}

// Processar envio de configurações do sistema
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
        $mysqli->query("
            UPDATE config_sistema SET
                valor_hora_extra = $vhe,
                entrada = '$ent', saida = '$sai',
                manha_inicio = '$mi', manha_fim = '$mf',
                tarde_inicio = '$ti', tarde_fim = '$tf'
        ");
    } else {
        $mysqli->query("
            INSERT INTO config_sistema 
                (valor_hora_extra, entrada, saida, manha_inicio, manha_fim, tarde_inicio, tarde_fim)
            VALUES 
                ($vhe, '$ent', '$sai', '$mi', '$mf', '$ti', '$tf')
        ");
    }

    header("Location: dashboard.php");
    exit;
}
?>
