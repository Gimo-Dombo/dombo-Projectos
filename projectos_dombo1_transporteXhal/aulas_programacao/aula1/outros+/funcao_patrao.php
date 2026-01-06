<?php

include 'php/conexao.php';
include 'acesso.php';

function calcularHorasTrabalhadas($funcionario_id, $periodo = 'mes') {
    global $mysqli;

    if (empty($funcionario_id)) {
        return "ID do funcionário não definido.";
    }

    $data_inicio = '';
    $data_fim = date('Y-m-d');

    switch ($periodo) {
        case 'mes':
            $data_inicio = date('Y-m-01');
            break;
        case '6meses':
            $data_inicio = date('Y-m-d', strtotime('-6 months'));
            break;
        case 'ano':
            $data_inicio = date('Y-01-01');
            break;
        default:
            $data_inicio = date('Y-m-01');
    }

    $query = "SELECT SUM(TIMESTAMPDIFF(SECOND, hora_entrada, hora_saida)) AS segundos_trabalhados 
              FROM presencas 
              WHERE id_funcionario = $funcionario_id 
              AND data BETWEEN '$data_inicio' AND '$data_fim'";

    $resultado = $mysqli->query($query);

    if ($resultado && $row = $resultado->fetch_assoc()) {
        $segundos = $row['segundos_trabalhados'] ?? 0;
        $horas = floor($segundos / 3600);
        $minutos = floor(($segundos % 3600) / 60);
        return "$horas horas e $minutos minutos";
    }

    return "0 horas";
}

function calcularHorasTrabalhadasSimples($entrada, $saida) {
    try {
        $entrada = new DateTime($entrada);
        $saida = new DateTime($saida);
        $intervalo = $entrada->diff($saida);
        return $intervalo->format('%H:%I');
    } catch (Exception $e) {
        return 'Erro ao calcular tempo';
    }
}

function calcularPeriodoProbatorio($dataAdmissao) {
    if (!$dataAdmissao) return false;
    try {
        $dataAdmissao = new DateTime($dataAdmissao);
        $hoje = new DateTime();
        $intervalo = $hoje->diff($dataAdmissao);
        return $intervalo->days <= 90;
    } catch (Exception $e) {
        return false;
    }
}

function carregarConfiguracoes($mysqli) {
    $res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
    return $res->fetch_assoc() ?: [
        'valor_hora_extra' => 50,
        'entrada' => '07:30',
        'saida' => '17:00',
        'manha_inicio' => '07:30',
        'manha_fim' => '12:00',
        'tarde_inicio' => '12:01',
        'tarde_fim' => '16:30'
    ];
}

$config = carregarConfiguracoes($mysqli);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['salvar_config'])) {
        $vhe = isset($_POST['valor_hora_extra']) ? (float) $_POST['valor_hora_extra'] : 50;
        $ent = $mysqli->real_escape_string($_POST['entrada']);
        $sai = $mysqli->real_escape_string($_POST['saida']);
        $mi  = $mysqli->real_escape_string($_POST['manha_inicio']);
        $mf  = $mysqli->real_escape_string($_POST['manha_fim']);
        $ti  = $mysqli->real_escape_string($_POST['tarde_inicio']);
        $tf  = $mysqli->real_escape_string($_POST['tarde_fim']);

        $res = $mysqli->query("SELECT COUNT(*) as total FROM config_sistema");
        $row = $res->fetch_assoc();

        if ($row['total'] > 0) {
            $mysqli->query("UPDATE config_sistema SET valor_hora_extra = $vhe, entrada = '$ent', saida = '$sai', manha_inicio = '$mi', manha_fim = '$mf', tarde_inicio = '$ti', tarde_fim = '$tf'");
        } else {
            $mysqli->query("INSERT INTO config_sistema (valor_hora_extra, entrada, saida, manha_inicio, manha_fim, tarde_inicio, tarde_fim) VALUES ($vhe, '$ent', '$sai', '$mi', '$mf', '$ti', '$tf')");
        }

        header('Location: dashboard_patrao1a.php');
        exit;
    }

    if (isset($_POST['funcionario_id'])) {
        $funcionario_id = intval($_POST['funcionario_id']);
        $res = $mysqli->query("SELECT * FROM usuarios WHERE id = $funcionario_id");
        $funcionario = $res->fetch_assoc();

        if ($funcionario) {
            $horas_trabalhadas_mes = calcularHorasTrabalhadas($funcionario_id, 'mes');
            $horas_trabalhadas_6meses = calcularHorasTrabalhadas($funcionario_id, '6meses');
            $horas_trabalhadas_ano = calcularHorasTrabalhadas($funcionario_id, 'ano');
            $periodo_probatorio = calcularPeriodoProbatorio($funcionario['data_admissao']);

            $foto = $funcionario['foto'] ?? 'padrao.png';
            $nome = $funcionario['nome'] ?? 'Funcionário não encontrado';
            $cargo = $funcionario['cargo'] ?? 'Cargo não encontrado';
        }
    }
}

function calcularValorPagar($horasTrabalhadas, $valorHora) {
    return $horasTrabalhadas * $valorHora;
}

function calcularValorPagarComExtras($horasTrabalhadas, $valorHora, $horasExtras) {
    return ($horasTrabalhadas * $valorHora) + ($horasExtras * $valorHora * 1.5);
}

function calcularValorPagarComExtrasEDesconto($horasTrabalhadas, $valorHora, $horasExtras, $faltas) {
    return (($horasTrabalhadas * $valorHora) + ($horasExtras * $valorHora * 1.5)) - ($faltas * $valorHora);
}

function calcularValorPagarComExtrasEDescontoENoturno($horasTrabalhadas, $valorHora, $horasExtras, $faltas, $adicionalNoturno) {
    return (($horasTrabalhadas * $valorHora) + ($horasExtras * $valorHora * 1.5)) - ($faltas * $valorHora) + ($adicionalNoturno * $valorHora * 1.2);
}

function calcularValorPagarComExtrasEDescontoENoturnoE13($horasTrabalhadas, $valorHora, $horasExtras, $faltas, $adicionalNoturno) {
    return ((($horasTrabalhadas * $valorHora) + ($horasExtras * $valorHora * 1.5)) - ($faltas * $valorHora) + ($adicionalNoturno * $valorHora * 1.2)) / 12;
}

function calcularValorPagarComExtrasEDescontoENoturnoE13EFerias($horasTrabalhadas, $valorHora, $horasExtras, $faltas, $adicionalNoturno) {
    return (((($horasTrabalhadas * $valorHora) + ($horasExtras * $valorHora * 1.5)) - ($faltas * $valorHora) + ($adicionalNoturno * $valorHora * 1.2)) / 12) + (($horasTrabalhadas * $valorHora) / 30);
}
function formatarHorasMinutos($segundos) {
    $horas = floor($segundos / 3600);
    $minutos = floor(($segundos % 3600) / 60);
    return "$horas horas e $minutos minutos";
}
return formatarHorasMinutos($row['segundos_trabalhados'] ?? 0);

function calcularPagamento($horas, $valorHora, $extras = 0, $faltas = 0, $noturno = 0, $com13 = false, $comFerias = false) {
    $base = $horas * $valorHora;
    $extrasValor = $extras * $valorHora * 1.5;
    $descontos = $faltas * $valorHora;
    $noturnoValor = $noturno * $valorHora * 1.2;

    $total = $base + $extrasValor - $descontos + $noturnoValor;

    if ($com13) $total += $total / 12;
    if ($comFerias) $total += $base / 30;

    return round($total, 2);
}



// Funções de formatação
function formatarDataSimples($data) {
    return date('Y-m-d', strtotime($data));
}
function formatarData($data) {
    return date('d/m/Y', strtotime($data));
}
function formatarDataHora($dataHora) {
    return date('d/m/Y H:i:s', strtotime($dataHora));
}
function formatarMoeda($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}
function formatarMoedaSimples($valor) {
    return number_format($valor, 2, ',', '.');
}
function formatarMoedaSimplesSemCifrao($valor) {
    return number_format($valor, 2, ',', '.');
}
function formatarMoedaSimplesSemCifraoSemDecimal($valor) {
    return number_format($valor, 0, '', '.');
}
function formatarMoedaSimplesSemCifraoSemDecimalComVirgula($valor) {
    return number_format($valor, 0, ',', '.');
}
function formatarMoedaSimplesSemCifraoComVirgula($valor) {
    return number_format($valor, 2, ',', '.');
}
function formatarMoedaSimplesSemCifraoComVirgulaSemDecimal($valor) {
    return number_format($valor, 0, ',', '.');
}
