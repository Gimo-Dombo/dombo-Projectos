<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['cargo']) || $_SESSION['cargo'] !== 'patrao') {
    echo json_encode(['status' => 'erro', 'mensagem' => '❌ Acesso negado.']);
    exit();
}

require __DIR__ . '/../php/conexao.php';
require 'funcoes_financeiras.php';

// Verifica se a conexão com o banco está ativa
if (!$mysqli || $mysqli->connect_error) {
    echo json_encode(["status" => "erro", "mensagem" => "❌ Erro ao conectar ao banco de dados."]);
    exit();
}

// Consulta funcionários
$sql = "SELECT id, nome, cargo, salario_base FROM usuarios WHERE cargo != 'patrao' ORDER BY nome ASC";
$query = $mysqli->query($sql);

if (!$query) {
    echo json_encode(["status" => "erro", "mensagem" => "❌ Erro na consulta ao banco de dados: " . $mysqli->error]);
    exit();
}

$funcionarios = [];

while ($f = $query->fetch_assoc()) {
    $id = intval($f['id']);
    $salario_base = floatval($f['salario_base']);
    $valor_hora = $salario_base / 160;

    // Busca informações financeiras
    $horas_trabalhadas = buscarHorasTrabalhadas($id);
    $faltas = buscarFaltas($id);
    $horas_extras = buscarHorasExtras($id);
    $horas_noturnas = buscarHorasNoturnas($id);
    $meses_trabalhados = buscarMesesTrabalhados($id);

    $pagamento_mensal = calcularPagamentoMensal($salario_base, $horas_trabalhadas, 160);
    $adicional_noturno = calcularAdicionalNoturno($horas_noturnas, $valor_hora);
    $decimo_terceiro = calcularDecimoTerceiro($salario_base, $meses_trabalhados);
    $ferias = calcularFerias($salario_base);

    $total_pagamento = $pagamento_mensal + $adicional_noturno + ($horas_extras * $valor_hora);

    $funcionarios[] = [
        'id' => $id,
        'nome' => htmlspecialchars($f['nome']),
        'cargo' => htmlspecialchars($f['cargo']),
        'salario_base' => number_format($salario_base, 2, ',', '.'),
        'horas_trabalhadas' => $horas_trabalhadas,
        'faltas' => $faltas,
        'horas_extras' => $horas_extras,
        'adicional_noturno' => number_format($adicional_noturno, 2, ',', '.'),
        'decimo_terceiro' => number_format($decimo_terceiro, 2, ',', '.'),
        'ferias' => number_format($ferias, 2, ',', '.'),
        'total_pagamento' => number_format($total_pagamento, 2, ',', '.')
    ];
}

// Retorno JSON estruturado
echo json_encode(['status' => 'sucesso', 'funcionarios' => $funcionarios], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

$mysqli->close();
?>